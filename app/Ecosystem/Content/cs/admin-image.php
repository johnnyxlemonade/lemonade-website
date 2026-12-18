<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Image',
    'intro' => 'Z jednoho originálu lze připravit různé velikosti obrázku. Adresu určuje název varianty a ID souboru.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-image',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'nahled-a-original' => [
            'title' => 'Náhled a originál',
            'blocks' => [
                '<p>Výpis publikací používá zmenšenou obálku, detail může nabídnout i originál. Obě adresy odkazují na stejný soubor s ID <code>123</code>. Název modulu se v adrese neuvádí.</p>',
                [
                    'file' => 'ImageUrlGenerator',
                    'id' => 'thumb',
                    'code' => $examples->load('ecosystem/admin-image/nahled-a-original.txt'),
                ],
                '<p>První volání vrátí <code>/api/image/card/123</code>, druhé <code>/api/image/original/123</code>. ID musí být kladné celé číslo.</p>',
            ],
        ],
        'registrace-variant' => [
            'title' => 'Registrace variant',
            'blocks' => [
                '<p>Administrace registruje varianty <code>admin-datagrid</code>, <code>admin-thumb</code> a <code>admin-preview</code>. Vlastní varianty pro veřejný web přidává aplikace do <code>ImageVariantRegistry</code>. Pro <code>card</code> zde volíme rozměry 320 × 180 px, výstup WebP a kvalitu 82.</p>',
                [
                    'file' => 'Definice varianty card',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/admin-image/registrace-variant.txt'),
                ],
                '<p>Každý název lze zaregistrovat jen jednou. Pokud varianta neexistuje, ID je neplatné nebo zdrojový obrázek není dostupný, endpoint vrátí <code>404</code>.</p>',
            ],
        ],
        'ulozeni-souboru-a-http-cache' => [
            'title' => 'Uložení souborů a HTTP cache',
            'blocks' => [
                '<p>Když stěhuju katalog, beru s sebou originály obálek. Náhledy klidně nechám na starém serveru. Jakmile někdo poprvé otevře výpis knih, Lemonade potřebné náhledy znovu vytvoří a uloží je do <code>storage/cache/images</code>.</p><p>Admin Platform najde originál podle cesty v <code>system_file.storage_path</code>. Ta se počítá od <code>storage/uploads</code>. Jestli má aplikace obrázek vydat, určuje implementace <code>ImageAssetResolverInterface</code>. Oba adresáře můžou zůstat mimo veřejnou část webu.</p><p>Když se čtenář vrátí do katalogu, prohlížeč může poslat <code>If-None-Match</code> s hodnotou <code>ETag</code> z minulé odpovědi. Pokud má pořád platný náhled, server vrátí <code>304</code> bez obrázku. Pošle-li prohlížeč i <code>If-Modified-Since</code>, přednost má <code>If-None-Match</code>.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/admin-image/instalace.txt'),
                ],
                '<p>V aplikaci zaregistrujte <code>Lemonade\\Image\\ImagePackageServiceProvider</code> a připojte <code>ImageAssetResolverInterface</code> ke službě, která zná původ a dostupnost souborů. <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> používá pro evidenci souborů <code>system_file</code>.</p>',
            ],
        ],
    ],
];
