<?php

declare(strict_types=1);

return [
    'intro' => 'An editor fixes a typo in a headline. The overnight import runs and the typo is back by morning. Every database operation succeeded. We just never decided who owns the headline once the article exists.',
    'sections' => [
        'model' => [
            'title' => 'Which fields the import owns',
            'blocks' => [
                '<p>One thing I like about <code>firstOrCreate</code> is that you can see the decision in the call itself. The model looks up a record using the first array. It only needs the second array to create a record.</p>',
                [
                    'file' => 'Finding or creating an article',
                    'id' => 'feature-model',
                    'source' => 'pages/architecture/first-or-create.txt',
                ],
                '<p>An article with that slug keeps its current title. If editors can change the slug too, I’d match on a stable ID from the source and put a unique constraint on it in case two imports run at once.</p>',
            ],
        ],
        'query' => [
            'title' => 'A separate query for the list',
            'blocks' => [
                '<p>For a single article, the model controls which fields I can write and can track timestamps and soft deletes. To list authors and their published article counts, I use the Query Builder. I select two columns, join the tables and let the database group the rows. For a large export I can read rows incrementally with a cursor.</p>',
            ],
        ],
        'commit' => [
            'title' => 'When the write is final',
            'blocks' => [
                '<p>I save the article and its relationships in one transaction. With <code>afterCommit</code> I can wait until it commits before scheduling a refresh of the list. Schema changes go into a migration in the package that owns the tables.</p>',
            ],
        ],
    ],
];
