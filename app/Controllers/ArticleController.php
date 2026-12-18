<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Documentation\DocumentationPageData;
use App\Ecosystem\EcosystemPageData;
use App\Examples\ExamplePageData;
use App\Features\FeaturePageData;
use App\Frontend\FrontendPageRenderer;
use App\Frontend\Page\SitePage;
use LogicException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final readonly class ArticleController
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
        $navigation = $this->pages->navigation($page->locale);
        $urls = $navigation->urls;
        $data = match ($page->section) {
            'documentation' => $this->documentation->article($page, $urls),
            'examples' => $this->examples->article($page, $urls),
            'ecosystem' => $this->ecosystem->article($page, $urls),
            'features' => $this->features->article($page, $navigation),
            default => throw new LogicException("Unknown article section $page->section"),
        };

        return $this->pages->render(
            page: $page,
            view: 'article',
            data: $data,
        );
    }
}
