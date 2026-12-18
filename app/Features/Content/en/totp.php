<?php

declare(strict_types=1);

return [
    'intro' => 'Open the sign-in page in two windows. Enter the correct password in both and type in the same code from your phone a few seconds apart. The authenticator is still showing it. Should the admin area let you in twice?',
    'sections' => [
        'pairing' => [
            'title' => 'The first code during setup',
            'blocks' => [
                '<p>To turn on two-factor authentication, you scan a QR code with an authenticator app. This gives your phone a secret key. The app combines the key with the current time to calculate a short numeric code. The server can perform the same calculation.</p>',
                '<p>I ask for a code during setup so we can check that both sides agree while the user still has the account open.</p>',
            ],
        ],
        'replay' => [
            'title' => 'Two windows, one code',
            'blocks' => [
                '<p>The framework verifies the time-based one-time password, or TOTP. Admin Platform also keeps track of the time step already used to sign in to that account. It rejects the second attempt in the same step. The phone has no way of knowing about the first sign-in and keeps displaying the code until it changes.</p>',
                '<p>Code attempts have a separate limit from password attempts. When investigating a sign-in problem, you can check the audit trail for enrolment, failed verifications and resets.</p>',
            ],
        ],
    ],
];
