<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Two-factor authentication (TOTP)',
    'intro' => 'After entering a password the user copies six digits from an authenticator app. I keep 042817 as a string in PHP so the leading zero survives.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Security/Totp/TotpVerifier.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'co-potrebuje-overovaci-sluzba' => [
            'title' => 'What verification needs',
            'blocks' => [
                '<p>I pass <code>verify()</code> the user’s secret, the submitted code and the settings used during enrollment. The defaults work here.</p>',
                [
                    'file' => 'Verifying the code',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/totp/co-potrebuje-overovaci-sluzba.txt'),
                ],
            ],
        ],
        'casovy-krok' => [
            'title' => 'Time steps',
            'blocks' => [
                '<p>Codes change every 30 seconds by default. What if the user reads one just before the boundary and submits a second later?</p><p><code>TotpVerifier</code> also checks the previous and next time steps. After success <code>matchedTimeStep()</code> identifies the step that matched.</p>',
            ],
        ],
        'opakovane-pouziti' => [
            'title' => 'Reusing a code',
            'blocks' => [
                '<p>A valid code may already have been used. <code>TotpVerifier</code> keeps no sign-in history.</p><p>When <code>isValid()</code> returns <code>true</code>, I try to record the step from <code>matchedTimeStep()</code> for that secret. I combine the check and write into one atomic operation so concurrent requests can’t both use the same step.</p><p><a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> includes two-factor settings and login history. You can <a href="' . e($urls->path('documentation.rate-limiter')) . '">limit code attempts</a> independently.</p>',
            ],
        ],
        'kdyz-se-kod-meni-tesne-pri-odeslani' => [
            'title' => 'Codes that change during submission',
            'blocks' => [
                '<p>In a test I set the clock via <code>ClockInterface</code> just before the boundary and advance it into the next step. I can test the same code without waiting by my phone.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Current step only</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Default settings</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Current step only',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/totp/kdyz-se-kod-meni-tesne-pri-odeslani.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Default settings',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/totp/kdyz-se-kod-meni-tesne-pri-odeslani-2.txt'),
                ],
                '</div></div><p><code>$secret</code> is a <code>TotpSecret</code> object and <code>$config</code> the original <code>TotpConfiguration</code>. By default verification checks the current, previous and next steps in that order. Record the matched step, even if the server received the code later.</p>',
            ],
        ],
        'kod-ma-spravnou-delku-a-presto-neprojde' => [
            'title' => 'Correct length but rejected',
            'blocks' => [
                '<p>Compare the enrollment settings with the verifier’s configuration. Check the algorithm, digits, time step in <code>TotpConfiguration</code> and the clock. Keep codes and secrets out of logs.</p>',
            ],
        ],
    ],
];
