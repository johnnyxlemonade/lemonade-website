<?php

declare(strict_types=1);

return [
    'intro' => 'On a book page I want the authors, cover, blurb and a list of editions. In search results I need a title, an author and the sentence containing the match. Both pages deal with the same book. Trying to make one template serve both tends to produce a lot of conditionals.',
    'sections' => [
        'data' => [
            'title' => 'What the template needs',
            'blocks' => [
                '<p>The controller passes named values to the template. I can then loop over the editions in plain PHP and print the year and publisher of each one. I want the database work done before rendering starts. A single query tucked inside a loop gets expensive with fifty books on the page.</p>',
                '<p>Book titles can contain quotes and characters such as <code>&amp;</code>. I escape each value on output according to where it goes, whether that’s ordinary text or an attribute on a link.</p>',
            ],
        ],
        'layout' => [
            'title' => 'What the pages share',
            'blocks' => [
                '<p>I keep the shared header and footer in the layout. Framework components handle metadata, breadcrumbs and pagination. With search results, the detail I always check is whether the link to page two still carries the search term.</p>',
                '<p>If both views use the same linked list of authors, that’s the piece I’d extract into a partial.</p>',
            ],
        ],
    ],
];
