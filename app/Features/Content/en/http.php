<?php

declare(strict_types=1);

return [
    'intro' => 'Renaming a section takes a minute. Finding every link to it can take considerably longer. There’s the menu, a link below each article, and the one you only remember when a notification lands in your inbox with the old URL.',
    'sections' => [
        'links' => [
            'title' => 'Where article URLs come from',
            'blocks' => [
                '<p>I give the article route a name and pass it the article ID when I need a link. If <code>/articles/42/</code> moves to <code>/magazine/42/</code>, I change the path in the route definition. The template and the code that builds the email keep using the same name.</p>',
                '<p>Of course, that won’t change a link in an email I sent last week. If people still need to follow that link, the old address needs a redirect of its own.</p>',
            ],
        ],
        'dispatch' => [
            'title' => 'When the controller runs',
            'blocks' => [
                '<p>In the other direction, the router uses the path and HTTP method to find the action to run. Middleware can answer first. A browser sending a CORS preflight request with <code>OPTIONS</code> is still asking whether it may send the actual request. There’s no reason to fetch an article from the database yet.</p>',
                '<p>When I investigate a <code>404</code>, the first thing I check is whether the detail action ran. A missing route and an article an editor has since deleted look much the same to the reader.</p>',
            ],
        ],
    ],
];
