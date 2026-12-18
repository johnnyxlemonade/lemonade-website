<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Localization',
    'intro' => 'To edit a label I change a translation. To change the URL I edit a route. The template brings them together.',
    'links' => [
        [
            $urls->path('examples.localization'),
            'Example · Missing translation',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'katalog-textu' => [
            'title' => 'Translation catalog',
            'blocks' => [
                '<p>The first segment of <code>messages.home</code> selects <code>messages.php</code> and the second selects <code>home</code> in its array. Put the Czech file in <code>app/Language/cs/</code>.</p>',
                [
                    'file' => 'app/Language/cs/messages.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/localization/messages.php.txt'),
                ],
                '<p><code>Localization.yaml</code> defines supported languages, the default language and the fallback for missing translations.</p>',
            ],
        ],
        'lokalizovany-odkaz' => [
            'title' => 'Localized links',
            'blocks' => [
                '<p>For the route <code>home</code> registered via <code>localizedGroup()</code>, <code>localizedUrl()</code> builds a URL in the current language. <code>lang()</code> gets the label from the catalog.</p>',
                [
                    'file' => 'PHP template',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/localization/lokalizovany-odkaz.txt'),
                ],
                '<p>The Czech label reads “Úvodní stránka”. Place the English text under <code>home</code> in <code>app/Language/en/messages.php</code>.</p>',
            ],
        ],
        'preklady-v-balicku' => [
            'title' => 'Package translations',
            'blocks' => [
                '<p>During <code>boot()</code> a provider can attach a directory containing <code>cs/messages.php</code>, <code>en/messages.php</code> and other locales.</p>',
                [
                    'file' => 'Inside boot()',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/localization/preklady-v-balicku.txt'),
                ],
            ],
        ],
        'kdyz-se-dva-preklady-jmenuji-stejne' => [
            'title' => 'Duplicate translation keys',
            'blocks' => [
                '<p>Framework translations load first, followed by provider resources in registration order and finally the application. Override one label by defining just that key in the application.</p>',
            ],
        ],
        'odkaz-na-stejnou-knihu-v-jinem-jazyce' => [
            'title' => 'The same book in another language',
            'blocks' => [
                '<p>A language switch should keep readers on the current book. I use the same localized route and ID and set the target language explicitly.</p>',
                [
                    'file' => 'English book page',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/localization/odkaz-na-stejnou-knihu-v-jinem-jazyce.txt'),
                ],
                '<p>Register <code>books.detail</code> inside <code>localizedGroup()</code> and enable English in configuration. Read the current language in the template with <code>currentLocale()</code>.</p>',
            ],
        ],
        'preklad-mimo-stranku' => [
            'title' => 'Translating outside a page',
            'blocks' => [
                '<p>For a queued order confirmation I pass the order’s language to <code>get()</code> on <code>TranslatorInterface</code>. One email shouldn’t change the locale of subsequent jobs.</p>',
                [
                    'file' => 'Translating for one recipient',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/localization/preklad-mimo-stranku.txt'),
                ],
                '<p>For a missing translation I inspect the catalog with <code>group("mail", $locale)</code>. <a href="' . e($urls->path('examples.localization')) . '">Diagnose a missing navigation label</a>.</p>',
            ],
        ],
    ],
];
