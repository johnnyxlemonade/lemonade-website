<?php

declare(strict_types=1);

namespace App\Frontend\Meta;

use App\Assets\SiteAssets;
use App\Frontend\SiteNavigation;
use App\Frontend\SiteSettings;
use App\Frontend\SiteUrlResolver;
use Lemonade\Framework\Component\Breadcrumb\BreadcrumbTrail;
use Lemonade\Framework\Component\Meta\Config\MetaConfig;
use Lemonade\Framework\Component\Meta\MetaComponent;
use Lemonade\Framework\Component\Meta\MetaData as PageMeta;
use Lemonade\Framework\Component\Meta\Sections\Dc;
use Lemonade\Framework\Component\Meta\Sections\Facebook;
use Lemonade\Framework\Component\Meta\Sections\Meta;
use Lemonade\Framework\Component\Meta\Sections\Twitter;

/**
 * Sestavuje metadata a strukturovana data verejne stranky
 */
final readonly class PageMetadata
{
    public function __construct(
        private MetaComponent $meta,
        private MetaConfig $config,
        private SiteUrlResolver $urls,
        private SiteAssets $assets,
    ) {}

    /** @return array{tags: string, graph: ?string} */
    public function render(string $id, SiteNavigation $navigation, BreadcrumbTrail $trail): array
    {
        $data = $this->page($id, $navigation);
        $factory = $this->meta->make($data)
            ->removeEntity(Meta::class)
            ->removeEntity(Dc::class)
            ->addEntity(new DocumentSection($data), 10);

        if ($id === 'missing') {
            $factory->removeEntity(Facebook::class)->removeEntity(Twitter::class);
        }

        return [
            'tags' => $this->meta->render($factory),
            'graph' => $id === 'missing' ? null : $this->graph($id, $navigation, $data, $trail),
        ];
    }

    private function page(string $id, SiteNavigation $navigation): PageMeta
    {
        $error = $id === 'missing';
        $home = $id === 'home';
        $locales = ['cs' => 'cs_CZ', 'en' => 'en_US'];
        $title = $home ? null : $navigation->title($id);
        if ($title !== null && str_contains($id, '.')) {
            [$section] = explode('.', $id, 2);
            $title .= $this->config->titleSeparator . $navigation->title($section);
        }

        return new PageMeta(
            websiteName: $home ? $navigation->title('home') : $this->config->websiteName,
            charset: $this->config->charset,
            viewport: $this->config->viewport,
            titleSeparator: $this->config->titleSeparator,
            title: $title,
            description: $navigation->description($id),
            author: SiteSettings::AUTHOR,
            robots: $error ? 'noindex, nofollow' : null,
            canonical: $error ? null : $this->urls->absolute($navigation->urls->path($id)),
            type: 'website',
            locale: $locales[$navigation->locale],
            image: $error ? null : $this->urls->absolute($this->assets->getSocialCard($navigation->locale)),
            imageAlt: $navigation->label('image'),
            custom: [
                'application-name' => SiteSettings::NAME,
                'google-site-verification' => $error ? null : SiteSettings::GOOGLE_SITE_VERIFICATION,
                'theme-color' => SiteSettings::COLOR,
                'color-scheme' => 'light dark',
                'referrer' => 'strict-origin-when-cross-origin',
                'og:site_name' => SiteSettings::NAME,
                'og:locale:alternate' => $locales[$navigation->other],
                'og:image:type' => 'image/png',
                'og:image:width' => '1200',
                'og:image:height' => '630',
                'twitter:card' => 'summary_large_image',
            ],
            alternates: $error ? [] : $this->urls->alternates($navigation->urls, $id),
        );
    }

    private function graph(string $id, SiteNavigation $navigation, PageMeta $data, BreadcrumbTrail $trail): string
    {
        $title = $data->getTitle();
        $url = $this->urls->absolute($navigation->urls->path($id));
        $origin = $this->urls->absolute();
        $website = [
            '@type' => 'WebSite', '@id' => $origin . '/#website', 'name' => SiteSettings::NAME,
            'url' => $origin . '/', 'inLanguage' => ['cs','en'],
        ];
        $author = [
            '@type' => 'Person', '@id' => $origin . '/#author', 'name' => SiteSettings::AUTHOR,
            'alternateName' => SiteSettings::AUTHOR_NICKNAME, 'url' => $this->urls->absolute($navigation->urls->path('about')),
            'sameAs' => [SiteSettings::GITHUB],
        ];
        $type = match ($id) {
            'contact' => 'ContactPage',
            'about' => 'AboutPage',
            default => 'WebPage',
        };
        $page = [
            '@type' => $type, '@id' => $url . '#page', 'url' => $url, 'name' => $title,
            'description' => $navigation->description($id), 'inLanguage' => $navigation->locale,
            'isPartOf' => ['@id' => $website['@id']], 'author' => ['@id' => $author['@id']],
        ];
        if ($id === 'home') {
            $page['mainEntity'] = [
                '@type' => 'SoftwareSourceCode', '@id' => $origin . '/#framework', 'name' => SiteSettings::NAME,
                'programmingLanguage' => 'PHP', 'codeRepository' => SiteSettings::GITHUB_REPOSITORY,
                'author' => ['@id' => $author['@id']], 'license' => 'https://www.apache.org/licenses/LICENSE-2.0',
            ];
        } else {
            $items = [];
            foreach ($trail->items() as $position => $item) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $position + 1,
                    'name' => $item->label(),
                    'item' => $item->url() === null ? $url : $this->urls->absolute($item->url()),
                ];
            }
            $page['breadcrumb'] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
        }
        return self::json(['@context' => 'https://schema.org','@graph' => [$website,$author,$page]]);
    }

    /** @param array<string, mixed> $data */
    private static function json(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }
}
