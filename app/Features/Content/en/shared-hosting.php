<?php

declare(strict_types=1);

return [
    'intro' => 'Most hosts make it easy to find out whether they run PHP. Finding out which PHP binary cron uses and how long it’s allowed to run can take a little more digging. Those details may decide whether the new books are in the catalogue by morning.',
    'sections' => [
        'space' => [
            'title' => 'What needs to fit on disk',
            'blocks' => [
                '<p>I check both web and command-line PHP against the installed package requirements, including <code>fileinfo</code>, <code>mbstring</code>, <code>xmlwriter</code> and my database driver. I point the web server at <code>public/</code> and reserve writable space outside it for logs, file cache and incomplete uploads.</p>',
                '<p>Chunking helps with the per-request limit. Even a 2 MiB chunk has to fit along with the request overhead. The disk still needs room for the entire file and any other uploads in progress.</p>',
            ],
        ],
        'cron' => [
            'title' => 'How much work fits in one run?',
            'blocks' => [
                '<p>I can cache to files and use MySQL or MariaDB for the queue and rate limiting. This setup works without Redis. With cron I can generate a sitemap, clean up expired uploads and run a worker with a limit on the number of jobs.</p>',
                '<p>If the host doesn’t allow additional processes, jobs can run synchronously and the sitemap can be generated on request. Before deploying I’d time how long a user has to wait for an email to be sent after clicking Save.</p>',
            ],
        ],
    ],
];
