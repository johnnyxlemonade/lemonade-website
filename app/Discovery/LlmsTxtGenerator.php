<?php

declare(strict_types=1);

namespace App\Discovery;

use App\Documentation\DocumentationRegistry;
use App\Ecosystem\PackageCatalog;
use App\Examples\ExampleCatalog;
use App\Features\FeatureRegistry;
use App\Frontend\SiteNavigation;
use App\Frontend\SiteSettings;
use App\Frontend\SiteUrlResolver;

/**
 * Sestavuje lokalizovany rozcestnik verejneho obsahu pro jazykove modely
 */
final readonly class LlmsTxtGenerator
{
    public function __construct(
        private SiteUrlResolver $urls,
    ) {}

    public function generate(SiteNavigation $navigation): string
    {
        $en = $navigation->locale === 'en';
        $entry = function (string $id, bool $summary = false) use ($navigation): string {
            return '- [' . $navigation->title($id) . '](' . $this->urls->absolute($navigation->urls->path($id)) . ')'
                . ($summary ? ': ' . $navigation->description($id) : '');
        };
        $lines = ['# ' . SiteSettings::NAME, '', '> ' . $navigation->description('home'), '',
            $navigation->label('composer'), '', '## ' . $navigation->label('start'), ''];
        foreach (['getting-started','architecture','features'] as $key) {
            $lines[] = $entry($key, true);
        }
        $lines[] = '- [GitHub](' . SiteSettings::GITHUB_REPOSITORY . ')';
        foreach (['documentation', 'features', 'examples', 'ecosystem'] as $section) {
            array_push($lines, '', '## ' . $navigation->title($section), '', $entry($section, true));
            if ($section === 'documentation') {
                foreach (DocumentationRegistry::categories() as $category) {
                    $lines[] = $entry($category->getRouteId(), true);
                    foreach (DocumentationRegistry::chaptersIn($category->getId()) as $chapter) {
                        $lines[] = $entry($chapter->getId());
                    }
                }

                continue;
            }
            $keys = match ($section) {
                'features' => FeatureRegistry::ids(),
                'examples' => ExampleCatalog::ids(),
                'ecosystem' => PackageCatalog::ids(),
            };
            foreach ($keys as $key) {
                $lines[] = $entry($key, $section === 'ecosystem');
            }
        }
        array_push(
            $lines,
            '',
            '## Optional',
            '',
            $entry('about'),
            $entry('contact'),
            '- [' . ($en ? 'Čeština' : 'English') . '](' . $this->urls->absolute($navigation->urls->path('home', $navigation->other) . 'llms.txt') . ')',
        );
        return implode("\n", $lines) . "\n";
    }
}
