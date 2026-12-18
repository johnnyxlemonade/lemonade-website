<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Image',
    'intro' => 'Create multiple image sizes from one original. The variant name and file ID determine the URL.',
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
                '<p>The book list uses small covers. A book page can offer the original. Both URLs refer to file ID <code>123</code> without a module name.</p>',
                [
                    'file' => 'ImageUrlGenerator',
                    'id' => 'thumb',
                    'code' => $examples->load('ecosystem/admin-image/nahled-a-original.txt'),
                ],
                '<p>The first call returns <code>/api/image/card/123</code> and the second <code>/api/image/original/123</code>. IDs must be positive integers.</p>',
            ],
        ],
        'registrace-variant' => [
            'title' => 'Registering variants',
            'blocks' => [
                '<p>The admin panel registers <code>admin-datagrid</code>, <code>admin-thumb</code> and <code>admin-preview</code>. The public application adds its variants to <code>ImageVariantRegistry</code>. For <code>card</code> we use 320 × 180 pixels, WebP and quality 82.</p>',
                [
                    'file' => 'Defining the card variant',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/admin-image/registrace-variant.txt'),
                ],
                '<p>Register each name once. Unknown variants, invalid IDs and unavailable originals return <code>404</code>.</p>',
            ],
        ],
        'ulozeni-souboru-a-http-cache' => [
            'title' => 'Storage and HTTP caching',
            'blocks' => [
                '<p>When I move the catalogue, I take the original covers with me. I can leave the thumbnails on the old server. The first time someone opens the book list, Lemonade generates the thumbnails it needs and saves them in <code>storage/cache/images</code>.</p><p>Admin Platform looks up the original using <code>system_file.storage_path</code>, a path relative to <code>storage/uploads</code>. The <code>ImageAssetResolverInterface</code> implementation decides whether the application can serve the image. Both directories can stay outside the public web root.</p><p>When a reader returns to the catalogue, the browser can send the previous <code>ETag</code> in <code>If-None-Match</code>. If the cached thumbnail is still valid, the server returns <code>304</code> without the image body. If the browser also sends <code>If-Modified-Since</code>, <code>If-None-Match</code> takes precedence.</p>',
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
                '<p>Register <code>Lemonade\\Image\\ImagePackageServiceProvider</code> and bind <code>ImageAssetResolverInterface</code> to a service that knows file origins and availability. <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> tracks files through <code>system_file</code>.</p>',
            ],
        ],
    ],
];
