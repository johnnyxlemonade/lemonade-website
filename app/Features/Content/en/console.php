<?php

declare(strict_types=1);

return [
    'intro' => 'If last night’s catalogue failed to import, I want to run the same import against the same file in the morning. Ideally I can just point the command at a saved copy and see which record stopped the run.',
    'sections' => [
        'command' => [
            'title' => 'What belongs in a command',
            'blocks' => [
                '<p>I let the command read arguments, report progress and return an exit code. A service handles the books themselves, so the admin area can call it too. That gives me one place to change the rules for matching books.</p>',
                '<p>Application commands are registered alongside the built-in ones. Run <code>vendor/bin/lemonade list</code> to see which commands are available in your installation. Here are three you might encounter during routine maintenance.</p>',
                '<dl class="feature-list"><dt>database:migrate:status</dt><dd>Check migration status</dd><dt>queue:work</dt><dd>Process queued jobs</dd><dt>upload:chunks:cleanup</dt><dd>Clean up expired uploads</dd></dl>',
            ],
        ],
        'schedule' => [
            'title' => 'When two runs overlap',
            'blocks' => [
                '<p>Cron only needs to know when to start a command. If the import takes twelve minutes and the next run is due in ten, two processes may work on the same records. For that job I guard against overlapping runs and make the writes safe to repeat.</p>',
                '<p>For a successful run I want counts of records read, saved and skipped. If the file can’t be opened, I expect a message on standard error and a non-zero exit code. An empty file and an unreadable file call for different responses.</p>',
            ],
        ],
    ],
];
