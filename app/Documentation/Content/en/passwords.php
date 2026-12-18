<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Passwords',
    'intro' => 'Changing the rules for new passwords shouldn’t lock existing users out. I keep new password validation separate from hash verification.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Security/BaseCrypt.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'nastaveni-noveho-hesla' => [
            'title' => 'Choosing a new password',
            'blocks' => [
                '<p><code>password()</code> accepts 15–128 UTF-8 characters and preserves leading and trailing spaces. Check the confirmation field too.</p>',
                [
                    'file' => 'FormValidation',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/passwords/nastaveni-noveho-hesla-2.txt'),
                ],
            ],
        ],
        'ulozeni-a-overeni' => [
            'title' => 'Storage and verification',
            'blocks' => [
                '<p>Store the result of <code>encPassword()</code> after validation. At login <code>checkHash()</code> takes the stored hash first. Use these methods as a pair because Lemonade handles passwords longer than 72 bytes.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">New password</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Sign-in</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'New password',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/passwords/ulozeni-a-overeni.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Sign-in',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/passwords/ulozeni-a-overeni-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'obnova-hashe' => [
            'title' => 'Refreshing a hash',
            'blocks' => [
                '<p>Only save a replacement hash if one was generated for the verified account. Failed attempts must leave the existing hash alone.</p>',
            ],
        ],
        'kdyz-uzivatel-zmeni-jediny-znak' => [
            'title' => 'Changing a single character',
            'blocks' => [
                '<p>I test a change near the end of a long password. Two strings can share the first 72 bytes. I use the same pair of methods as in the application.</p>',
                [
                    'file' => 'Testing with synthetic inputs',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/passwords/kdyz-uzivatel-zmeni-jediny-znak.txt'),
                ],
                '<p>The rule counts characters and hashing works in bytes. Those often differ in Czech, so I repeat the test with accents.</p>',
            ],
        ],
        'starsi-ucet' => [
            'title' => 'Older accounts',
            'blocks' => [
                '<p>Verify the existing password against the stored hash first. <code>needsRehash()</code> tells me whether to update the hash. <code>password()</code> decides whether a newly chosen password is acceptable.</p>',
            ],
        ],
    ],
];
