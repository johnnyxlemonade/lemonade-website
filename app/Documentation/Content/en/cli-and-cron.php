<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CLI and cron',
    'intro' => 'For a nightly import I want to run the same command by hand and use its exit code to check the outcome.',
    'links' => [
        [
            $urls->path('examples.installation-and-cli'),
            'Example · PHP under cron',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/cli-commands.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'definice-prikazu' => [
            'title' => 'Defining a command',
            'blocks' => [
                '<p><code>app:hello</code> prints a greeting and returns <code>0</code> for success. For <code>list</code> or <code>help</code> the console can read metadata without instantiating the command.</p>',
                [
                    'file' => 'app/Console/HelloCommand.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/cli-and-cron/HelloCommand.php-2.txt'),
                ],
            ],
        ],
        'registrace-a-spusteni' => [
            'title' => 'Registration and execution',
            'blocks' => [
                '<p>Under <code>cli</code> in <code>Config.yaml</code> add <code>Commands</code>. In <code>Commands.yaml</code> the name <code>app:hello</code> maps to the command class.</p>',
                [
                    'file' => 'app/Config/Commands.yaml',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/cli-and-cron/Commands.yaml-2.txt'),
                ],
                [
                    'file' => 'Terminal',
                    'id' => 'sample1-2',
                    'code' => $examples->load('documentation/cli-and-cron/registrace-a-spusteni.txt'),
                ],
                '<p>This crontab entry runs daily at 08:00. Replace <code>/var/www/app</code> with your project path.</p>',
                [
                    'file' => 'Crontab',
                    'id' => 'sample1-4',
                    'code' => $examples->load('documentation/cli-and-cron/registrace-a-spusteni-2.txt'),
                ],
            ],
        ],
        'co-vidi-planovac' => [
            'title' => 'What the scheduler sees',
            'blocks' => [
                '<p>Run as the cron user and read the exit code immediately. The kernel returns <code>1</code> for an unknown command.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/cli-and-cron/co-vidi-planovac.txt'),
                ],
            ],
        ],
        'kdyz-rucni-spusteni-funguje' => [
            'title' => 'When it works manually',
            'blocks' => [
                '<p>Compare the working directory, PHP path, extensions and environment. If the command isn’t listed, check <code>Commands</code> under <code>cli</code> in the manifest. Set the schedule on the server.</p>',
            ],
        ],
        'prejmenovani-prikazu-pouzivaneho-cronem' => [
            'title' => 'Renaming a command used by cron',
            'blocks' => [
                '<p>In a long-running application the command name may live in a scheduler outside the repository. I keep the old name as a temporary alias.</p>',
                [
                    'file' => 'Entry in the commands list',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/cli-and-cron/prejmenovani-prikazu-pouzivaneho-cronem-2.txt'),
                ],
                '<p>Replace the original definition and update the main name in <code>name()</code>. Names and aliases must be unique. The console lists the configured description and resolves the class only at execution.</p>',
            ],
        ],
    ],
];
