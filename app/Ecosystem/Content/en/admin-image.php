<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Image',
    'intro' => 'I upload each book cover to the catalogue once. Readers see a thumbnail in the book list and can click it to open the full-size cover.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-image',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'nahled-a-original' => [
            'title' => 'Thumbnails and originals',
            'blocks' => [
                '<p>Say the cover has file ID <code>123</code> in the admin panel. I’ve registered a variant called <code>card</code> for the book list. In the template I use the same ID to build both URLs.</p>',
                [
                    'file' => 'ImageUrlGenerator',
                    'id' => 'thumb',
                    'code' => $examples->load('ecosystem/admin-image/nahled-a-original.txt'),
                ],
                '<p>I use <code>$thumbnail</code> (<code>/api/image/card/123</code>) for the image’s <code>src</code> and <code>$original</code> (<code>/api/image/original/123</code>) for the link’s <code>href</code>. The number at the end is the file ID. It has to be a positive integer. Neither URL includes the module name.</p>',
            ],
        ],
        'registrace-variant' => [
            'title' => 'Registering variants',
            'blocks' => [
                '<p>The admin panel registers three variants of its own, <code>admin-datagrid</code>, <code>admin-thumb</code> and <code>admin-preview</code>. For the catalogue I add <code>card</code> to <code>ImageVariantRegistry</code>. I’ve got 320 × 180 pixels to work with on each card, so I’ll use that size and save the thumbnail as WebP with a quality setting of 82 and a white background.</p>',
                [
                    'file' => 'Defining the card variant',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/admin-image/registrace-variant.txt'),
                ],
                '<p>Book covers are a good example of why the crop matters. I left out the <code>mode</code> argument, so the default is <code>CenterCover</code>. Fitting a portrait cover into that wide space can crop the title right off the top. To keep the entire cover visible, I’d add <code>use Lemonade\\Framework\\Image\\Value\\ImageVariantMode;</code> to the imports and pass <code>mode: ImageVariantMode::Contain</code> to the <code>ImageVariantDefinition</code> constructor.</p>'
                . '<p>You can register each name only once. The endpoint returns <code>404</code> if the browser requests an unknown variant, the file ID is invalid or the application can’t serve the original.</p>',
            ],
        ],
        'ulozeni-souboru-a-http-cache' => [
            'title' => 'Storage and HTTP caching',
            'blocks' => [
                '<p>When I move the catalogue to another server, I take the original covers with me. I leave the thumbnails behind. Calling <code>url()</code> just builds the URL. The first time a browser requests a thumbnail, Lemonade generates it and saves it in <code>storage/cache/images</code>. The next request can use that copy.</p>'
                . '<p>Admin Platform stores the path to each original in <code>system_file.storage_path</code>, relative to <code>storage/uploads</code>. The implementation of <code>ImageAssetResolverInterface</code> decides whether the application can serve the image. Both originals and thumbnails can stay outside the web root.</p>'
                . '<p>What if a reader comes back to the catalogue and the browser already has a copy of the thumbnail? The browser can send the <code>ETag</code> from the previous response in the <code>If-None-Match</code> header. If it matches, the server returns <code>304</code> without sending the image again. If the request also includes <code>If-Modified-Since</code>, <code>If-None-Match</code> takes precedence.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/admin-image/instalace.txt'),
                ],
                '<p>Register <code>Lemonade\\Image\\ImagePackageServiceProvider</code> in your application. In the DI container, bind <code>ImageAssetResolverInterface</code> to the service that looks up the original by file ID and checks whether the application can serve it. <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> looks up files in the <code>system_file</code> table.</p>',
            ],
        ],
    ],
];
