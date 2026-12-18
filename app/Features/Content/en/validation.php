<?php

declare(strict_types=1);

return [
    'intro' => 'A checkout form asks whether I’m buying for myself or for a company. The answer controls whether the company name field appears. It’s easy to hide that field in HTML and leave a question unanswered. What should the server do with its value?',
    'sections' => [
        'rules' => [
            'title' => 'Which value controls the rule',
            'blocks' => [
                '<p>The email address must be present, have the right format and fit the length limit. The account type must match one of two known values. Only one of those values makes the company name mandatory.</p>',
                [
                    'file' => 'Checkout details',
                    'id' => 'feature-validation',
                    'source' => 'pages/features/feature-validation-en.txt',
                ],
                '<p>Try entering a company name and switching back to a personal purchase. <code>requiredIf</code> no longer requires a value. That still leaves the question of what to do with the name already entered. I leave it out when building a personal order.</p>',
            ],
        ],
        'feedback' => [
            'title' => 'Putting an error next to its field',
            'blocks' => [
                '<p>If just one field fails, I repopulate the ordinary fields and show the message next to the offending field in the visitor’s language. Passwords are one field I deliberately leave blank.</p>',
                '<p>A check I reuse, such as a rule for internal order numbers, can become a named custom rule. I check the CSRF token separately. Even an order with perfectly valid fields could have been submitted from another site.</p>',
            ],
        ],
    ],
];
