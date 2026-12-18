<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Documentation\DocumentationPageData;
use App\Ecosystem\EcosystemPageData;
use App\Examples\ExamplePageData;
use App\Features\FeaturePageData;
use App\Frontend\FrontendPageRenderer;
use App\Frontend\Page\SitePage;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final readonly class PageController
{
    public function __construct(
        private FrontendPageRenderer $pages,
        private DocumentationPageData $documentation,
        private ExamplePageData $examples,
        private EcosystemPageData $ecosystem,
        private FeaturePageData $features,
    ) {}

    public function show(ServerRequestInterface $request): ResponseInterface
    {
        $page = SitePage::fromRequest($request);
        $urls = $this->pages->navigation($page->locale)->urls;
        $data = match (true) {
            str_starts_with($page->id, 'documentation.category.') => $this->documentation->category($page),
            default => match ($page->id) {
                'home' => [
                    ...$this->documentation->overview($page->locale),
                    ...$this->ecosystem->overview($page->locale),
                ],
                'missing', 'documentation' => $this->documentation->overview($page->locale),
                'architecture', 'getting-started' => $this->examples->samples($page->id, $urls),
                'features' => $this->features->overview($page->locale),
                'examples' => $this->examples->overview(),
                'ecosystem' => $this->ecosystem->overview($page->locale),
                'contact' => $this->ecosystem->contact(),
                default => [],
            },
        };

        return $this->pages->render(
            page: $page,
            view: match (true) {
                str_starts_with($page->id, 'documentation.category.') => 'documentation-category',
                default => match ($page->id) {
                    'documentation', 'ecosystem' => 'catalog',
                    default => $page->id,
                },
            },
            data: $data,
        );
    }
}
