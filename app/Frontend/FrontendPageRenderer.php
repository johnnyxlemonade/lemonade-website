<?php

declare(strict_types=1);

namespace App\Frontend;

use App\Documentation\DocumentationRegistry;
use App\Frontend\Meta\PageMetadata;
use App\Frontend\Page\SitePage;
use Lemonade\Framework\Component\Breadcrumb\BreadcrumbComponent;
use Lemonade\Framework\Component\Breadcrumb\BreadcrumbTrail;
use Lemonade\Framework\View\ViewRendererInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Vykresluje verejne stranky se sdilenym layoutem a metadaty
 */
final readonly class FrontendPageRenderer
{
    public function __construct(
        private ViewRendererInterface $views,
        private SiteNavigationFactory $navigation,
        private BreadcrumbComponent $breadcrumbs,
        private PageMetadata $metadata,
    ) {}

    public function navigation(string $locale): SiteNavigation
    {
        return $this->navigation->create($locale);
    }

    /**
     * Obsah i layout pouzivaji stejnou navigaci a jazyk pozadavku
     */
    /** @param array<string, mixed> $data */
    public function render(SitePage $page, string $view, array $data = [], int $status = 200): ResponseInterface
    {
        $navigation = $this->navigation->create($page->locale);
        $trail = $this->breadcrumbTrail($page, $navigation);
        $common = [
            'id' => $page->id,
            'section' => $page->section,
            'navigation' => $navigation,
            'locale' => $page->locale,
        ];

        $content = $this->views->content(
            template: 'pages.' . $view,
            data: $common + $data,
        );
        $hasContentsPanel = substr_count($content, 'id="side"') === 1;

        return $this->views->render(
            template: 'layouts.site',
            data: $common + [
                'content' => $content,
                'hasContentsPanel' => $hasContentsPanel,
                'trail' => $trail,
                'meta' => $this->metadata->render($page->id, $navigation, $trail),
            ],
            status: $status,
        )->withHeader('Content-Language', $page->locale);
    }

    private function breadcrumbTrail(SitePage $page, SiteNavigation $navigation): BreadcrumbTrail
    {
        $trail = $this->breadcrumbs->empty();
        $trail->add($navigation->label('home'), $navigation->urls->path('home'));

        if ($page->id === 'home') {
            return $trail;
        }

        if ($page->section !== $page->id) {
            $trail->add($navigation->title($page->section), $navigation->urls->path($page->section));
            if ($page->section === 'documentation') {
                if (SiteRouteMap::isDocumentationCategory($page->id)) {
                    return $trail->add($navigation->title($page->id));
                }

                $category = DocumentationRegistry::categoryFor($page->id);
                $trail->add($category->getTitle($page->locale), $navigation->urls->path($category->getRouteId()));
            }
        }

        return $trail->add($navigation->title($page->id));
    }
}
