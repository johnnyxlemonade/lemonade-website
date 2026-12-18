<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Service providers',
    'intro' => 'My catalog package registers a citation formatter and a template directory. They belong to different stages of startup.',
    'links' => [
        [
            $urls->path('examples.service-providers'),
            'Example · Replacing a price list',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'kdy-je-sluzba-dostupna' => [
            'title' => 'When a service becomes available',
            'blocks' => [
                '<p>Describe service construction in <code>register()</code>. Once every provider has registered, the kernel freezes the definitions and calls <code>boot()</code>. The provider can now request the template registry.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">PublicationProvider.php</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Providers.yaml</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">Config.yaml</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'PublicationProvider.php',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/packages/PublicationProvider.php.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Providers.yaml',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'Config.yaml',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/packages/Config.yaml.txt'),
                ],
                '</div></div>',
            ],
        ],
        'poradi-provideru' => [
            'title' => 'Provider order',
            'blocks' => [
                '<p>A provider that depends on another implements <code>DependentServiceProviderInterface</code>. Keeping that dependency in the class makes it clear even if someone reorders the YAML.</p>',
                [
                    'file' => 'Method on the dependent provider',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/service-providers/poradi-provideru.txt'),
                ],
            ],
        ],
        'chyba-pri-startu' => [
            'title' => 'Startup failures',
            'blocks' => [
                '<p>A missing provider or dependency cycle stops startup before registration. Keep the current request out of provider constructors. Use a <a href="' . e($urls->path('documentation.service-lifetimes')) . '">request-scoped service</a>.</p>',
            ],
        ],
        'jedno-rozsireni-pro-web-i-prikaz' => [
            'title' => 'One extension for web and CLI',
            'blocks' => [
                '<p>Both the book page and the console export need the formatter. Loading providers only under <code>http</code> would work on the web and fail on the first export.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Config.yaml</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Providers.yaml</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Config.yaml',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/service-providers/Config.yaml.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Providers.yaml',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
                '</div></div><p>Append this provider to your existing list. The class comes from the <a href="' . e($urls->path('examples.custom-package')) . '">downloadable package</a>.</p>',
            ],
        ],
        'co-zavislost-zaridi' => [
            'title' => 'What a dependency guarantees',
            'blocks' => [
                '<p><code>requires()</code> orders providers already listed. It won’t add missing classes. Independent providers retain configuration order and their <code>boot()</code> methods run in that order.</p><p>Add a <a href="' . e($urls->path('documentation.dependency-injection')) . '#dekorator-v-praxi">decorator</a> during registration. To attach a template directory wait for <code>boot()</code>, when the definitions are already frozen.</p>',
            ],
        ],
    ],
];
