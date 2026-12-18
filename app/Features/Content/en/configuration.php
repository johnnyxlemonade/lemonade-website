<?php

declare(strict_types=1);

return [
    'intro' => 'The site has moved to a new domain. Every menu link works, yet the morning email still points at the old address. My first question is where that email came from. A scheduled command running overnight had no browser request to tell it the domain.',
    'sections' => [
        'modules' => [
            'title' => 'Which settings get loaded?',
            'blocks' => [
                '<p>I put settings needed by both the website and the console in shared modules. Database connections are a good example. The HTTP middleware list is little use to an overnight import, so I load it only for web requests.</p>',
                '<p>Values from YAML and environment variables are mapped to typed objects. For absolute links I configure <code>app.base_url</code> from <code>APP_BASE_URL</code>. The process that sends the email needs that value too.</p>',
            ],
        ],
        'process' => [
            'title' => 'Which user runs cron?',
            'blocks' => [
                '<p>I run the command as the cron user, from the same directory and with the same PHP binary. It may turn out that only the web server received the updated variable. Clearing configuration files won’t help in that case.</p>',
                '<p>In production, HTTP and CLI have separate configuration caches. On the next startup, changes to tracked files or environment values in use trigger a rebuild of the relevant cache. A worker that’s still running also needs a restart.</p>',
            ],
        ],
    ],
];
