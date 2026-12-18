<?php

declare(strict_types=1);

return [
    'intro' => 'An editor saves an article and returns to the news page. A message above the latest twenty articles reads “Article saved.” If I put that whole page into a shared cache, the next visitor will see the confirmation too.',
    'sections' => [
        'key' => [
            'title' => 'What belongs in the cache key',
            'blocks' => [
                '<p>I pass <code>remember()</code> a callback that loads the articles. It runs only when there’s no valid result for the key. If the list depends on language, section and page number, I need all three in the key.</p>',
                '<p>Leave out the language and the first person to open the page after the cache is cleared chooses the language for everyone else. You can spend a whole afternoon testing in one language and never notice.</p>',
                '<p>A file cache works for the public list. Libraries expecting a PSR-6 cache pool can use the same storage.</p>',
            ],
        ],
        'flash' => [
            'title' => 'A message for the next page',
            'blocks' => [
                '<p>After saving the article I add a confirmation through <code>FlashBagInterface</code> and redirect the editor. The destination page consumes the message from that editor’s session. Refreshing the page shouldn’t show it again. Sessions can use native PHP storage, files, a database or Redis.</p>',
            ],
        ],
    ],
];
