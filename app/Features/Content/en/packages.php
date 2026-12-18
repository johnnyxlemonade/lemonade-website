<?php

declare(strict_types=1);

return [
    'intro' => 'Imagine two sites listing publications. One groups books by series, the other by author. They agree on one detail. A bibliographic citation should look exactly the same on both sites, right down to the punctuation.',
    'sections' => [
        'boundary' => [
            'title' => 'Where the package ends',
            'blocks' => [
                '<p>I’d put the citation formatter and its template in a package. Each site would keep its own book selection, URLs and navigation. A change to the author order in a citation then needs a release of just that package.</p>',
                [
                    'file' => 'Rendering a citation',
                    'id' => 'citation-view',
                    'source' => 'pages/features/citation-view.txt',
                ],
                '<p>The part before <code>::</code> tells the view renderer which namespace to search for <code>citation</code> in. Another template on the same site can have the same short name.</p>',
            ],
        ],
        'provider' => [
            'title' => 'Connecting the package to the application',
            'blocks' => [
                '<p>Composer installs the package and autoloads its classes. A service provider registers services and makes the templates available. It can declare a dependency on another provider in <code>requires()</code>. The framework checks those dependencies and orders the providers before registration.</p>',
                '<p>Packages can also carry translations, migrations or a console command. For the citation I’d start with a few tests against the formatted output. Each site can adopt a new version on its own schedule.</p>',
            ],
        ],
    ],
];
