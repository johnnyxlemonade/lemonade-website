<?php

declare(strict_types=1);

return [
    'intro' => 'When an API turns down a request, I want to know how long I have to wait. I’d also like to know whether that last attempt just made the wait longer.',
    'sections' => [
        'window' => [
            'title' => 'Fifteen seconds from the first request',
            'blocks' => [
                '<p>Set the limit to three requests in fifteen seconds. Send one straight away, another four seconds in and a third at eight seconds. Try a fourth at ten seconds and you have five seconds left to wait. The deadline hasn’t moved.</p>',
                [
                    'demo' => 'limit',
                ],
                '<p>The automatic run starts with an empty counter and retries the rejected request when the window expires. In manual mode, try leaving a gap. If you send the next request at twenty seconds, the new window ends at thirty-five.</p>',
            ],
        ],
        'key' => [
            'title' => 'Whose requests count together?',
            'blocks' => [
                '<p>The database rate limiter stores a count and an expiry time for each key in MySQL or MariaDB. An API might use a client identifier as the key. If the client exceeds its allowance, I can return <code>429 Too Many Requests</code> and, in our example, the header <code>Retry-After: 5</code>.</p>',
                '<p>What we know about a visitor changes during sign-in. At the password prompt, Admin Platform uses the login name and IP address. By the time the visitor enters a code from their phone, the password has been verified and we can count attempts against a known account.</p>',
            ],
        ],
    ],
];
