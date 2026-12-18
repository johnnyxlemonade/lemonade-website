<?php

declare(strict_types=1);

return [
    'intro' => 'When I’m reading an English blurb, I sometimes switch to Czech to see which title the book was published under here. If the language switcher takes me to the home page, I have to find the book all over again.',
    'sections' => [
        'identity' => [
            'title' => 'Finding the other edition of the page',
            'blocks' => [
                '<p>Take <code>/knihy/42/mesto-na-labi/</code>. Both the section name and the final segment may change in translation. The English URL might be <code>/en/books/42/a-town-on-the-elbe/</code>. In both cases I’m looking up record 42.</p>',
                '<p>I build the link from the target route and the translated book data. For the title itself, <code>Slugger</code> converts “Město na Labi” to <code>mesto-na-labi</code>. I can choose a language and maximum length on each call.</p>',
            ],
        ],
        'fallback' => [
            'title' => 'When a translation is missing',
            'blocks' => [
                '<p>For a missing button label it’s useful that the translator can fall back to another language. With an unfinished blurb, I’d ask the editors whether it’s ready to publish at all. The editorial team decides which languages a page is available in.</p>',
                '<p>One small detail tends to surface during translation. I give translators the whole sentence showing the number of books found. The number may belong in a different place in another language.</p>',
            ],
        ],
    ],
];
