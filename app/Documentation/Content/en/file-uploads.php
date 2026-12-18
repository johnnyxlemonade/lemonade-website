<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'File uploads',
    'intro' => 'A cover and a PDF arrive through the same form but need different rules on the server.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'profil-pro-pdf' => [
            'title' => 'PDF profile',
            'blocks' => [
                '<p>In the <code>http</code> section of <code>app/Config/Config.yaml</code> add <code>Upload</code>. In <code>app/Config/Upload.yaml</code> define the <code>publication</code> profile. The application chooses a profile based on the file’s purpose.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Upload.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">PHP template</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">In the POST action</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Upload.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/file-uploads/Upload.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'PHP template',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/file-uploads/profil-pro-pdf-3.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'In the POST action',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/file-uploads/profil-pro-pdf-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'pole-a-profil' => [
            'title' => 'Field and profile',
            'blocks' => [
                '<p>Inject <code>Lemonade\\Framework\\Upload\\UploadFactory</code> into the controller. The first argument to <code>upload()</code> names the form field and the second selects the profile. Check permissions and <a href="' . e($urls->path('documentation.csrf')) . '">CSRF</a> on the POST route.</p>',
            ],
        ],
        'co-se-overuje' => [
            'title' => 'Validation checks',
            'blocks' => [
                '<p>The <code>accept</code> attribute helps you pick a PDF in the browser. On the server I can’t rely on the extension alone.</p><p>Lemonade writes the data to a <code>.part</code> file in the destination directory, counting bytes as they arrive. The file gets its final name only after the size, extension and detected MIME type pass validation. In this example, <code>64MB</code> means 64 × 1,024 × 1,024 bytes.</p>',
            ],
        ],
        'kam-se-soubor-ulozil' => [
            'title' => 'Finding the stored file',
            'blocks' => [
                '<p>Save <code>storedRelativePath()</code> with the attachment. See <a href="' . e($urls->path('documentation.private-storage')) . '">private storage</a> for downloads. If your host limits request size, use <a href="' . e($urls->path('documentation.chunked-uploads')) . '">chunked uploads</a> with the same profile.</p>',
            ],
        ],
        'prilohy-u-jednotlivych-kapitol' => [
            'title' => 'Chapter attachments',
            'blocks' => [
                '<p>I can attach a PDF to each chapter in one form. With field names like <code>chapters[42]</code>, PSR-7 groups the files so I can pick the one for the chapter I’m saving.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">Single field</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Chapter attachment</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'Single field',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/file-uploads/prilohy-u-jednotlivych-kapitol.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Chapter attachment',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/file-uploads/prilohy-u-jednotlivych-kapitol-2.txt'),
                ],
                '</div></div><p>Both use the same profile. For optional attachments check whether the editor selected a file. Renaming a chapter can then leave the old PDF alone.</p>',
            ],
        ],
        'pripona-sedi-presto-soubor-neprosel' => [
            'title' => 'When the extension looks right',
            'blocks' => [
                '<p>A form can submit an image renamed to <code>kniha.pdf</code>. The server detects its type with <code>fileinfo</code>, verifies the extension against <code>MimeTypeCatalog</code> and applies <code>UploadRiskPolicy</code>. Profiles don’t accept <code>allowed_mime_types</code>.</p>',
            ],
        ],
    ],
];
