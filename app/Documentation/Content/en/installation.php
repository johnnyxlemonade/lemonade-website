<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Installation and first application',
    'intro' => 'I start a project with a single heading. Seeing it tells me the server found the entry point, Composer loaded my classes and the router reached the controller.',
    'links' => [
        [
            $urls->path('getting-started'),
            'Download the project',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/http-flow.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'instalace-pres-composer' => [
            'title' => 'Installing with Composer',
            'blocks' => [
                '<p>Run this from the project root with PHP 8.3–8.6, Composer 2.2 or newer and the <code>fileinfo</code>, <code>mbstring</code> and <code>xmlwriter</code> extensions.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/installation/instalace-pres-composer.txt'),
                ],
            ],
        ],
        'vstupni-soubor' => [
            'title' => 'Entry point',
            'blocks' => [
                '<p>All requests pass through <code>public/index.php</code>. The variable <code>$root</code> points one directory up, where <code>vendor/</code> and <code>app/</code> live.</p>',
                [
                    'file' => 'public/index.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/installation/index.php.txt'),
                ],
            ],
        ],
        'prvni-odpoved' => [
            'title' => 'The first response',
            'blocks' => [
                '<p>In <code>composer.json</code> map <code>App</code> to <code>app/</code> using PSR-4, then run <code>composer dump-autoload</code>. These files come from the <a href="' . e($urls->path('getting-started')) . '">downloadable project</a>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">composer.json</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">app/Config/Routing.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">app/Controllers/HomeController.php</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'composer.json',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/installation/composer.json-2.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/installation/Routing.php.txt'),
                ],
                '</div><div id="files-2-1-file-2">',
                [
                    'file' => 'app/Controllers/HomeController.php',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/installation/HomeController.php-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'lokalni-server' => [
            'title' => 'Local server',
            'blocks' => [
                '<p>Start the server in the project root. The <code>-t public</code> option selects the public directory.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/installation/lokalni-server.txt'),
                ],
                '<p>If <code>http://127.0.0.1:8000/</code> returns <code>404</code>, check that <code>GET /</code> has a <a href="' . e($urls->path('documentation.routing')) . '">route</a>. The <a href="' . e($urls->path('getting-started')) . '">sample project</a> already includes a home page.</p>',
            ],
        ],
        'kde-hledat-chybu' => [
            'title' => 'Troubleshooting',
            'blocks' => [
                '<p>If <code>vendor/autoload.php</code> is missing, install dependencies in the directory indicated by <code>$root</code>. For a <code>404</code> check the method as well as the path. Here <code>GET /</code> should return “My first Lemonade page”.</p>',
            ],
        ],
        'projde-pozadavek-az-do-aplikace' => [
            'title' => 'Did the request reach the application?',
            'blocks' => [
                '<p>Before changing the router, I compare two URLs. The first is the sample home page. I deliberately left the second unregistered.</p>',
                [
                    'file' => 'In a second terminal',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/installation/projde-pozadavek-az-do-aplikace.txt'),
                ],
                '<p>I expect <code>200</code> and a heading from the first URL and <code>404</code> from the second. A directory listing suggests the wrong document root. For class loading errors, check filename case too.</p>',
            ],
        ],
        'jake-php-spousti-composer' => [
            'title' => 'Which PHP runs Composer?',
            'blocks' => [
                '<p>On a machine with multiple PHP versions I check requirements where I installed the packages.</p>',
                [
                    'file' => 'Project root',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/installation/jake-php-spousti-composer.txt'),
                ],
                '<p>This checks the console. The web server may use different PHP versions or extensions. <a href="' . e($urls->path('examples.installation-and-cli')) . '">Compare the shell and cron</a>.</p>',
            ],
        ],
    ],
];
