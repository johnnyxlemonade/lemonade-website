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
                '<p>Lemonade checks the PDF against the profile limit and reserves its full declared size against the quota. It appends each chunk to the same <code>.part</code> file in the destination directory. By the time the last chunk arrives, the file is already in one piece.</p>',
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
                '<p>Once the server acknowledges the last chunk, call <code>complete($uploadId)</code>. Lemonade validates the whole file just as it would for a regular upload.</p><p>Your application supplies the <code>$saveAttachment</code> callback. It saves the PDF path with the publication and returns only once the database transaction commits. If the operation fails, it throws an exception so the code never reaches <code>confirm()</code>. It uses <code>$uploadId</code> to avoid creating a second attachment on a retry. To cancel an unfinished upload, use <code>$chunks-&gt;abort($uploadId)</code>.</p>',
            ],
        ],
        'vychozi-limity' => [
            'title' => 'Default limits',
            'blocks' => [
                '<p>The defaults come from <code>ChunkUploadConfig</code>. Use <code>chunkBytes()</code> to size chunks in the browser. Schedule the cleanup command to remove expired sessions and abandoned work files. Starting another upload won’t trigger cleanup.</p><dl class="field-types"><dt><code>2 MiB</code></dt><dd>Maximum chunk size.</dd><dt><code>3,600 s</code></dt><dd>Upload lifetime.</dd><dt><code>128</code></dt><dd>Concurrent uploads.</dd><dt><code>512 MiB</code></dt><dd>Total reserved capacity.</dd><dt><code>1 024</code></dt><dd>Maximum chunks per file.</dd></dl>',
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
                '<p>I have the same publication open in two tabs. Both try to resume the same upload at 4 MiB. By the time the server handles the second request, it may already have 6 MiB. It won’t append the same chunk twice.</p><p>Check how many bytes the server has acknowledged, then send the remaining chunks one at a time.</p>',
            ],
        ],
        'kdy-lze-dokonceni-zopakovat' => [
            'title' => 'Retrying completion',
            'blocks' => [
                '<p>What if the response goes missing just as the last of those 25 MiB reaches the server? I’d rather not send the whole PDF again.</p><p>Until the session expires, you can check access again and repeat <code>complete($uploadId)</code>. If the first call succeeded, you’ll get the original result back. Before creating an attachment, check whether the application already saved it on the first attempt.</p><p>If validation rejects an image because its format isn’t allowed, the session ends. Choose another file to start a new upload.</p>',
            ],
        ],
    ],
];
