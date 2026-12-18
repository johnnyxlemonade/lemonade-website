<?php

declare(strict_types=1);

return [
    'intro' => 'On a slow connection, there’s one thing I want to know about an upload. If the connection drops just before the end, how much will I have to send again?',
    'sections' => [
        'offset' => [
            'title' => 'How much the server has received',
            'blocks' => [
                '<p>With the default chunk size of 2 MiB, a 5 MiB file takes three requests. The last chunk is just 1 MiB. Select 5 MiB below and try pausing during the second chunk. Resuming repeats the interrupted chunk. The first one has already been acknowledged.</p>',
                [
                    'demo' => 'upload',
                ],
                '<p>A browser can send an entire chunk and lose the connection before the reply arrives. That’s why I resume from the byte count stored on the server. On each write, the server checks that the chunk starts at the expected offset and fits within the declared file size.</p>',
            ],
        ],
        'profiles' => [
            'title' => 'Book covers and downloadable files',
            'blocks' => [
                '<p>For a cover I need to know the image dimensions. For a PDF manuscript I care about who can download it. I give each field its own upload profile with a size limit, allowed file types and a storage destination.</p>',
                '<p>Space is reserved against the quota when the upload starts. Lemonade appends each chunk to the same working file. When you complete the upload, it checks the total size and passes the file to the regular upload validator. It compares the detected file type with the extension. Images can also be checked for dimensions and re-encoded. I keep private attachments outside the public directory and check access on download.</p>',
                '<p>The application decides who may attach a file to a particular record. Admin Platform supplies the upload routes and browser controls.</p>',
            ],
        ],
    ],
];
