<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Chunked uploads',
    'intro' => 'A 25 MiB PDF upload breaks after 14 MiB. Where should it resume? The browser might have sent the last chunk without receiving an acknowledgment.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'zahajeni-prenosu' => [
            'title' => 'Starting an upload',
            'blocks' => [
                '<p>Use the <a href="' . e($urls->path('documentation.file-uploads')) . '">publication profile</a> and <code>Lemonade\\Framework\\Upload\\Chunk\\ChunkUploadService</code>. Supply routes, permissions and ownership checks in your application. Here <code>$ownerId</code> is the authenticated user’s ID.</p>',
                [
                    'file' => 'Creating the upload',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/chunked-uploads/zahajeni-prenosu.txt'),
                ],
                '<p>The service reserves the declared size before writing. It rejects files over the profile limit before creating temporary data.</p>',
            ],
        ],
        'zapis-dalsi-casti' => [
            'title' => 'Appending a chunk',
            'blocks' => [
                '<p>Check ownership and access to the target record on every operation. Send one chunk as the body. The <code>$offset</code> parameter is the next byte position. Verify it’s a nonnegative integer.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Checking ownership</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Receiving bytes</button><button type="button" aria-controls="files-1-1-file-2" aria-pressed="false">Completion</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Checking ownership',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/chunked-uploads/zapis-dalsi-casti-4.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Receiving bytes',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/chunked-uploads/zapis-dalsi-casti-2.txt'),
                ],
                '</div><div id="files-1-1-file-2">',
                [
                    'file' => 'Completion',
                    'id' => 'files-1-1-code-2',
                    'code' => $examples->load('documentation/chunked-uploads/zapis-dalsi-casti-3.txt'),
                ],
                '</div></div>',
            ],
        ],
        'odeslani-z-prohlizece' => [
            'title' => 'Sending from the browser',
            'blocks' => [
                '<p><code>sendPart</code> calls your endpoint. Return JSON with the confirmed offset and throw on errors. Wait for acknowledgment before sending the next chunk.</p>',
                [
                    'file' => 'JavaScript',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/chunked-uploads/odeslani-z-prohlizece.txt'),
                ],
            ],
        ],
        'kdyz-se-ztrati-odpoved' => [
            'title' => 'Lost responses',
            'blocks' => [
                '<p>After a disconnect, retrieve <code>$chunks-&gt;session($uploadId)-&gt;currentOffset</code> from your endpoint and resume with the same file. After 14 MiB the next offset is <code>14680064</code>. <a href="' . e($urls->path('features.upload')) . '#offset">Try interrupting an upload</a>.</p>',
            ],
        ],
        'dokonceni-nebo-zruseni' => [
            'title' => 'Completing or cancelling',
            'blocks' => [
                '<p>Once the sizes match, call <code>complete()</code> for normal upload validation. Success closes the session. Repeating the call won’t return the result again. Cancel unfinished uploads with <code>abort($uploadId)</code>.</p>',
            ],
        ],
        'vychozi-limity' => [
            'title' => 'Default limits',
            'blocks' => [
                '<p><code>ChunkUploadConfig</code> defines the limits. Respect <code>chunkBytes()</code> on the client. A console command cleans up expired uploads.</p><dl class="field-types"><dt><code>2 MiB</code></dt><dd>Maximum chunk size.</dd><dt><code>3,600 s</code></dt><dd>Upload lifetime.</dd><dt><code>128</code></dt><dd>Concurrent uploads.</dd><dt><code>512 MiB</code></dt><dd>Total reserved capacity.</dd><dt><code>1 024</code></dt><dd>Maximum chunks per file.</dd></dl>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample5-2',
                    'code' => $examples->load('documentation/chunked-uploads/vychozi-limity.txt'),
                ],
            ],
        ],
        'dve-karty-jeden-prenos' => [
            'title' => 'Two tabs, one upload',
            'blocks' => [
                '<p>Two tabs have confirmation for 4 MiB and both send the next chunk. The server serializes writes per session. The first advances the offset to 6 MiB. The second uses a stale offset, so the bytes aren’t appended twice.</p><p>Read the server offset again. Sending chunks of the same file in parallel will only cause more conflicts.</p>',
            ],
        ],
        'kdy-lze-dokonceni-zopakovat' => [
            'title' => 'Retrying completion',
            'blocks' => [
                '<p>An invalid image detected during <code>complete()</code> ends the session. Choose another file. Storage failures may leave an upload available. Before retrying, check for an existing attachment and an active session.</p>',
            ],
        ],
    ],
];
