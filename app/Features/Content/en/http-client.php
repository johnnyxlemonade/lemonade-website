<?php

declare(strict_types=1);

return [
    'intro' => 'A supplier sends a complete list of books every evening. Anything missing from the list goes off sale. With that rule in place, a single line returning an empty array on any error can take an entire bookshop off sale.',
    'sections' => [
        'response' => [
            'title' => 'When is the catalogue really empty?',
            'blocks' => [
                '<p>A connection failure leaves me without a response. A <code>503</code> is a response saying the service is unavailable. Even a <code>200</code> can come with an HTML error page where I expected JSON. In all three cases I keep the data from the last successful import.</p>',
                '<p>Only after parsing the response and checking its structure do I consider an empty list meaningful. For a full catalogue I’d still ask someone to confirm a change of that size.</p>',
            ],
        ],
        'transport' => [
            'title' => 'Choosing a client',
            'blocks' => [
                '<p>The importer takes a <code>Psr\\Http\\Client\\ClientInterface</code> in its constructor. Lemonade provides integrations for Guzzle, Symfony HTTP Client and PHP-HTTP cURL. I install the client I want and configure it in the application.</p>',
                '<p>I can set a connection timeout separately from the overall request timeout. I’m happy to allow time for a large catalogue to download. I don’t want to wait that long just to establish a connection.</p>',
            ],
        ],
    ],
];
