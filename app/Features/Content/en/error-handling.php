<?php

declare(strict_types=1);

return [
    'intro' => 'Suppose the database connection drops while loading a book. The book page, the API and the nightly export all use that same piece of code. What should the code loading the book print on screen?',
    'sections' => [
        'boundary' => [
            'title' => 'Who’s waiting for the result?',
            'blocks' => [
                '<p>I wouldn’t print anything at that point. I’d leave the response to the part of the application that knows who’s waiting. Switch between the callers below to see how each one handles the same failure.</p>',
                [
                    'demo' => 'errors',
                ],
                '<p>An export makes the problem particularly easy to see. Print an error in the middle of a CSV row and the next application may treat it as a book title. I send data to standard output and errors to <code>stderr</code>. The exit code tells the caller whether the command succeeded.</p>',
            ],
        ],
        'missing' => [
            'title' => 'When to return a 404',
            'blocks' => [
                '<p>If the query succeeds and there’s no book with that ID, I can return a <code>404</code>. If the connection fails, I’ve learnt nothing about whether the book exists. Returning an empty result in both cases would make the cause much harder to trace.</p>',
                '<p>I look for the exception details in the error log and keep debugging off in production.</p>',
            ],
        ],
    ],
];
