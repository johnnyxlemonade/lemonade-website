<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Configuration and environments',
    'intro' => 'My website and console read the same database, but rendering a page doesn’t require a command list. The manifest controls what loads.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/configuration.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'vyber-konfigurace' => [
            'title' => 'Selecting configuration',
            'blocks' => [
                '<p>Without <code>app/Config/Config.yaml</code> Lemonade uses its defaults. With a manifest it loads <code>shared</code> first, then either <code>http</code> or <code>cli</code>.</p>',
                [
                    'file' => 'app/Config/Config.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/configuration/Config.yaml.txt'),
                ],
                '<p>Here <code>App.yaml</code> and <code>Providers.yaml</code> always load, <code>Commands.yaml</code> only in the console and <code>HtmlMinify.yaml</code> only on the web. Every listed file must exist. Routes from <code>Routing.php</code> load separately.</p>',
            ],
        ],
        'promenne-prostredi' => [
            'title' => 'Environment variables',
            'blocks' => [
                '<p>Set the site URL in <code>APP_BASE_URL</code> on the server. An absent variable falls back to <code>default</code>.</p>',
                [
                    'file' => 'app/Config/App.yaml',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/configuration/App.yaml.txt'),
                ],
                '<p>Supply <code>APP_SECRET</code> through the server environment and keep it out of version control.</p>',
            ],
        ],
        'pridani-modulu' => [
            'title' => 'Adding a module',
            'blocks' => [
                '<p>Creating <code>Database.yaml</code> alone won’t activate it. In the <code>shared</code> list in <code>Config.yaml</code> add <code>Database</code>. Follow the same pattern for other YAML files, preserving existing entries.</p>',
                [
                    'file' => 'app/Config/Config.yaml',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/configuration/Config.yaml-2.txt'),
                ],
            ],
        ],
        'kdyz-se-nastaveni-neprojevi' => [
            'title' => 'When settings don’t take effect',
            'blocks' => [
                '<p>Check that the file belongs to the active branch. Routes in <code>Routing.php</code> load separately. Each production entry point has its <a href="' . e($urls->path('documentation.environment')) . '">own configuration cache</a>.</p>',
            ],
        ],
        'proc-se-novy-soubor-nenacetl' => [
            'title' => 'Why a file wasn’t loaded',
            'blocks' => [
                '<p>Check the manifest name. With <code>Database</code> Lemonade looks for <code>.yaml</code> or <code>.yml</code>. An explicit extension must match exactly, including case on Linux.</p>',
                [
                    'file' => 'One configuration for both entry points',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/configuration/proc-se-novy-soubor-nenacetl.txt'),
                ],
                '<p>Without a manifest Lemonade uses defaults rather than scanning the directory. <code>Routing.php</code> loads separately and can also serve commands that use routes.</p>',
            ],
        ],
        'kdy-pouziji-php-misto-yaml' => [
            'title' => 'When to use PHP instead of YAML',
            'blocks' => [
                '<p>A PHP configuration file must return an object implementing <code>ConfigDefinitionInterface</code>. A plain array from <code>return</code> won’t work. A YAML environment reference usually covers single-value overrides.</p><p>If the change only affects CLI, compare <a href="' . e($urls->path('documentation.environment')) . '">both process environments</a>.</p>',
            ],
        ],
    ],
];
