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
                '<p>Originals live in <code>storage/uploads/images/originals</code> and derivatives in <code>storage/cache/images</code>. The web server needs no direct access to either. The <code>ImageAssetResolverInterface</code> implementation decides file availability.</p><p>A returning browser can send <code>If-None-Match</code> or <code>If-Modified-Since</code>. A valid cached copy gets <code>304</code> without the image body. When both headers are present, <code>ETag</code> takes precedence.</p>',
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
