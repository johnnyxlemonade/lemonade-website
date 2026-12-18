<?php

declare(strict_types=1);

return [
    'intro' => 'A single book appears under its author, in several subjects and in search results. Readers can change the sort order and page size too. I’d rather avoid enumerating every possible way of getting to a book when building a sitemap.',
    'sections' => [
        'source' => [
            'title' => 'One URL per published book',
            'blocks' => [
                '<p>For a static page I only need a route name. For books I add a provider that iterates over published titles and yields the detail URL for each one. Where I know the date of the last content change, I include it with the URL.</p>',
                '<p>If just one blurb changed overnight, the sitemap should reflect that. Stamping every book with the time of the nightly export would throw that information away.</p>',
            ],
        ],
        'generate' => [
            'title' => 'When to generate the XML',
            'blocks' => [
                '<p>On a small site the sitemap can be built on request. For a large catalogue I prefer to generate it from the command line as soon as the import finishes.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'feature-sitemap',
                    'source' => 'documentation/sitemap/vetsi-katalog.txt',
                ],
                '<p>I set limits on the URL count and uncompressed size per file. The framework splits the output as needed, creates a sitemap index and can compress the files with gzip. I can then include the sitemap URL in the <code>robots.txt</code> configuration.</p>',
                '<p>I leave private manuscripts out of the selection entirely. The application still has to check access if someone knows the URL.</p>',
            ],
        ],
    ],
];
