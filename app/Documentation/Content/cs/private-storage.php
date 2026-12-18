<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Privátní úložiště',
    'intro' => 'Odkaz na přílohu může zůstat stejný i po výměně PDF. Čtenáři do adresy dávám identifikátor přílohy. Který soubor se za ním skrývá, zjišťuje aplikace.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'tri-ruzne-udaje' => [
            'title' => 'Tři různé údaje',
            'blocks' => [
                '<p>Po úspěšném uložení dostanete objekt <code>UploadedFile</code>. Každá z těchto metod se hodí k jinému účelu.</p><dl class="field-types"><dt><code>storedFilename()</code></dt><dd>Vygenerované jméno na disku.</dd><dt><code>storedRelativePath()</code></dt><dd>Cesta od adresáře storage, včetně uploads/.</dd><dt><code>storedPath()</code></dt><dd>Absolutní cesta k souboru na aktuálním serveru.</dd></dl>',
            ],
        ],
        'stazeni-pres-aplikaci' => [
            'title' => 'Stažení přes aplikaci',
            'blocks' => [
                '<p>Controller vyhledá přílohu podle ID, ověří oprávnění a ze záznamu získá cestu. Pro právě uložené PDF může odpověď sestavit přímo z výsledku uploadu.</p>',
                [
                    'file' => 'Odpověď po ověření přístupu',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/private-storage/stazeni-pres-aplikaci.txt'),
                ],
            ],
        ],
        'presun-na-jiny-server' => [
            'title' => 'Přesun na jiný server',
            'blocks' => [
                '<p>Když stěhuju katalog na jiný server, přenesu s databází i originály ze <code>storage/uploads</code>. Projekt tam klidně může ležet v jiném adresáři. Cestu, kterou jsem si u PDF uložil z <code>storedRelativePath()</code>, stačí připojit k nové cestě do <code>storage</code>. Čtenáři přitom dál funguje i odkaz, který jsem mu poslal před rokem.</p>',
            ],
        ],
        'vymena-pdf-u-vydane-knihy' => [
            'title' => 'Výměna PDF u vydané knihy',
            'blocks' => [
                '<p>Při opravě překlepu v tiráži nechávám původní PDF na místě, dokud není uložená nová verze a v databázi potvrzená změna cesty. I během nahrávání tak čtenáři odkaz funguje.</p>',
                [
                    'file' => 'Údaje pro záznam přílohy',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/private-storage/vymena-pdf-u-vydane-knihy.txt'),
                ],
                '<p>Při neúspěšném zápisu do databáze bych jinak přišel o starý soubor a zůstal by mi nový, na který nic neodkazuje. Pro úklid původního souboru po úspěšném zápisu se hodí <a href="' . e($urls->path('documentation.transactions')) . '">afterCommit()</a>. Ověřte ještě, že soubor nepoužívá jiná příloha.</p>',
            ],
        ],
    ],
];
