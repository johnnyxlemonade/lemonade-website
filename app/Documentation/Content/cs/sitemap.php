<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Sitemap a robots.txt',
    'intro' => 'Při sestavení mapy katalogu vycházím ze stejného výběru dat jako u veřejného výpisu. Díky tomu se mi v XML neobjeví rozpracovaná publikace.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/discovery.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'routy-a-verejna-adresa' => [
            'title' => 'Routy a veřejná adresa',
            'blocks' => [
                '<p>Zařaďte <code>Discovery</code> do společné konfigurace, pokud budete mapu vytvářet i z konzole. V ukázce existuje pojmenovaná routa <code>home</code> a <code>base_url</code> odpovídá veřejné doméně.</p>',
                [
                    'file' => 'app/Config/Discovery.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/sitemap/Discovery.yaml.txt'),
                ],
            ],
        ],
        'adresy-publikaci' => [
            'title' => 'Adresy publikací',
            'blocks' => [
                '<p>Vlastní třídu implementující <code>SitemapProviderInterface</code> přidejte do <code>sitemap.providers</code>. Metoda <code>urls()</code> může vracet jednotlivé položky průběžně. V příkladu má repozitář metodu <code>published()</code> a každá kniha má připravený slug.</p>',
                [
                    'file' => 'Metoda provideru',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/sitemap/adresy-publikaci.txt'),
                ],
            ],
        ],
        'vetsi-katalog' => [
            'title' => 'Větší katalog',
            'blocks' => [
                '<p>Pro sestavení předem změňte <code>mode</code> na <code>cache</code>. Dělení řídí <code>max_urls_per_file</code> a <code>max_uncompressed_bytes</code>. Po vygenerování zkontrolujte veřejnou adresu první i poslední knihy a ověřte, že soubory uvedené v indexu jsou dostupné.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/sitemap/vetsi-katalog.txt'),
                ],
            ],
        ],
        'v-mape-je-porad-stara-adresa-knihy' => [
            'title' => 'V mapě je pořád stará adresa knihy',
            'blocks' => [
                '<p>Po změně názvu se může změnit i <a href="' . e($urls->path('documentation.slugs')) . '">slug</a>. V režimu <code>stream</code> se při požadavku znovu volá provider. V režimu <code>cache</code> čte web poslední vygenerovaný soubor. Do plánovače proto dávám sestavení mapy až za import katalogu.</p><p>Zkontrolujte také doménu ve výsledném <code>loc</code>. Při generování z konzole chybí informace z prohlížeče, takže u relativních cest záleží na <code>base_url</code>.</p>',
            ],
        ],
        'odkaz-z-robots-txt' => [
            'title' => 'Odkaz z robots.txt',
            'blocks' => [
                '<p>Ukázka patří pod <code>config.robots</code>. Robotům zpřístupní adresu mapy a požádá je, aby neprocházeli administraci.</p>',
                [
                    'file' => 'Discovery.yaml',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/sitemap/Discovery.yaml-2.txt'),
                ],
                '<p>Po nasazení otevřete <code>/robots.txt</code> a zkuste odkaz na mapu. Oprávnění uživatelů k administraci musí aplikace dál kontrolovat při každém požadavku.</p>',
            ],
        ],
    ],
];
