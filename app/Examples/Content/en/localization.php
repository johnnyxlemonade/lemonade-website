<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Where does a link go if its translation is missing?',
    'intro' => 'The English menu still shows the Czech label “Články”. Before debugging the routes, I check the generated href.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Missing translation" hidden><button type="button" aria-controls="variant-lokalizace-0" aria-pressed="true">Link text</button><button type="button" aria-controls="variant-lokalizace-1" aria-pressed="false">Link destination</button></div><div id="variant-lokalizace-0">',
        [
            'file' => 'navigation.php',
            'id' => 'variant-lokalizace-0-code',
            'code' => $examples->load('examples/localization/navigation.php.txt'),
        ],
        '<p class="case-result">The sample falls back to Czech if a key is missing from the English catalog.</p></div><div id="variant-lokalizace-1">',
        [
            'file' => 'navigation.php',
            'id' => 'variant-lokalizace-1-code',
            'code' => $examples->load('examples/localization/navigation.php-2.txt'),
        ],
        '<p class="case-result">The router builds the URL for the selected language. Adding “Articles” to the translation catalog won’t change it.</p></div></div>',
    ],
    'topic' => 'documentation.localization',
    'links' => [
        [
            $urls->path('documentation.localization'),
            'Localization documentation',
        ],
    ],
    'sections' => [
        'odkud-se-vzala-cestina' => [
            'title' => 'Why is the label in Czech?',
            'blocks' => [
                '<p>First I compare the keys in both catalogs. Load <code>Localization</code> in <code>Config.yaml</code>. Here Czech is both the default language and the fallback for missing English translations.</p>',
                [
                    'file' => 'app/Config/Localization.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/localization/Localization.yaml.txt'),
                ],
            ],
        ],
        'slovniky' => [
            'title' => 'Translation catalogs',
            'blocks' => [
                '<p>Both languages use <code>navigation.articles</code>. Each loads <code>navigation.php</code> from its own directory.</p>',
                [
                    'file' => 'app/Language/cs/navigation.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/localization/navigation.php-3.txt'),
                ],
                [
                    'file' => 'app/Language/en/navigation.php',
                    'id' => 'sample1-2',
                    'code' => $examples->load('examples/localization/navigation.php-4.txt'),
                ],
            ],
        ],
        'odkaz-v-navigaci' => [
            'title' => 'Navigation link',
            'blocks' => [
                '<p>The <code>localizedGroup()</code> method registers localized paths for <code>articles</code>. In the template, <code>localizedUrl()</code> supplies the URL and <code>lang()</code> the label.</p>',
                [
                    'file' => 'Excerpt from app/Config/Routing.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/localization/odkaz-v-navigaci.txt'),
                ],
                [
                    'file' => 'app/Views/navigation.php',
                    'id' => 'sample2-2',
                    'code' => $examples->load('examples/localization/navigation.php-5.txt'),
                ],
            ],
        ],
    ],
];
