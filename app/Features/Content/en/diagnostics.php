<?php

declare(strict_types=1);

return [
    'intro' => 'On a slow book listing I usually start by changing the page size. First I ask for ten books, then fifty. If the SQL query count jumps from eleven to fifty-one, I have a pretty good idea where to start looking.',
    'sections' => [
        'headers' => [
            'title' => 'What the response headers tell me',
            'blocks' => [
                '<p>With HTTP diagnostics enabled, the headers show request duration, peak PHP memory use, query count and total query time. For an API I can compare the two responses right in the client.</p>',
                '<p>One query may have fetched all the books and another looked up each author in turn. The counts alone can’t prove that. The separate Profiler development package lets me inspect individual queries and template rendering. It might be the covers that are being loaded in a loop.</p>',
            ],
        ],
        'comparison' => [
            'title' => 'Choosing a fair comparison',
            'blocks' => [
                '<p>After the change I repeat both page sizes with the same filters. I record the first request after deployment separately. It may be preparing configuration that’s already available to subsequent requests.</p>',
                '<p>For an intermittent problem I start with the time and URL of the request. They help me locate the relevant entries in the daily HTTP, application and error logs kept outside the public directory.</p>',
            ],
        ],
    ],
];
