<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Why does the import work by hand but fail overnight?',
    'intro' => 'The web server and console can run different versions of PHP. Even the command in my terminal doesn’t tell me which executable cron uses.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="PHP under cron" hidden><button type="button" aria-controls="variant-instalace-a-cli-0" aria-pressed="true">From a terminal</button><button type="button" aria-controls="variant-instalace-a-cli-1" aria-pressed="false">From a scheduled job</button></div><div id="variant-instalace-a-cli-0">',
        [
            'file' => 'Terminal',
            'id' => 'variant-instalace-a-cli-0-code',
            'code' => $examples->load('examples/installation-and-cli/example.txt'),
        ],
        '<p class="case-result">I get the path and version of PHP found by my shell. I need the same information from the scheduled job.</p></div><div id="variant-instalace-a-cli-1">',
        [
            'file' => 'VersionCommand.php',
            'id' => 'variant-instalace-a-cli-1-code',
            'code' => $examples->load('examples/installation-and-cli/VersionCommand.php.txt'),
        ],
        '<p class="case-result">I also compare working directories. A difference often points to a relative file path.</p></div></div>',
    ],
    'topic' => 'documentation.cli-and-cron',
    'links' => [
        [
            $urls->path('documentation.cli-and-cron'),
            'CLI and cron documentation',
        ],
    ],
    'sections' => [
        'stejny-prikaz-ve-dvou-prostredich' => [
            'title' => 'One command, two environments',
            'blocks' => [
                '<p>For a failed nightly import I want the PHP version from cron itself. Here Composer loads <code>App\\</code> classes from <code>app/</code>. If Lemonade is already installed, start with <code>VersionCommand.php</code>.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/installation/instalace-pres-composer.txt'),
                ],
            ],
        ],
        'trida-prikazu' => [
            'title' => 'Command class',
            'blocks' => [
                '<p>The console and web server can use different PHP versions. Here <code>PHP_VERSION</code> belongs to the terminal process.</p>',
                [
                    'file' => 'app/Console/VersionCommand.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/installation-and-cli/VersionCommand.php-2.txt'),
                ],
            ],
        ],
        'registrace-a-spusteni' => [
            'title' => 'Registration and execution',
            'blocks' => [
                '<p>In <code>app/Config/Config.yaml</code> add <code>Commands</code> under <code>cli</code>. After registration in <code>Commands.yaml</code>, <code>app:version</code> appears in <code>list</code>.</p>',
                [
                    'file' => 'app/Config/Commands.yaml',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/installation-and-cli/Commands.yaml.txt'),
                ],
                [
                    'file' => 'Terminal',
                    'id' => 'sample2-2',
                    'code' => $examples->load('examples/installation-and-cli/registrace-a-spusteni.txt'),
                ],
            ],
        ],
    ],
];
