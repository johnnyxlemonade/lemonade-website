<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Produkční nasazení',
    'intro' => 'Když do katalogu přidávám vydavatele, musí po nasazení zůstat čitelná i kniha uložená před několika lety. Stejnou změnu musím promyslet pro rozpracované importy.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/configuration.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'sestaveni-aplikace' => [
            'title' => 'Sestavení aplikace',
            'blocks' => [
                '<p>Composer nainstaluje verze z <code>composer.lock</code> a vynechá vývojové závislosti. Pokud projekt sestavuje vlastní CSS a JavaScript, připravte i tyto soubory.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/production-deployment/sestaveni-aplikace.txt'),
                ],
                '<p>V prostředí serveru nastavte <code>APP_ENV</code> na <code>production</code>, vypněte <code>APP_DEBUG</code> a doplňte <code>APP_SECRET</code>. Hodnota <code>APP_BASE_URL</code> musí odpovídat veřejné adrese aplikace.</p>',
            ],
        ],
        'prepnuti-verze' => [
            'title' => 'Přepnutí verze',
            'blocks' => [
                '<p>Kořen webu nasměrujte do <code>public/</code>. Ověřte, že PHP může zapisovat do používaných adresářů <code>storage/cache</code> a <code>storage/writable</code>. Před přepnutím na novou verzi zkontrolujte <a href="' . e($urls->path('documentation.migrations')) . '">stav migrací</a>.</p><p>Po nasazení načtěte stránku a zkontrolujte aplikační log. U aplikace s přihlášením vyzkoušejte i přístup k účtu. Pokud frontu obsluhují dlouho běžící procesy, ověřte, že už používají novou verzi kódu.</p>',
            ],
        ],
        'starsi-zaznamy' => [
            'title' => 'Starší záznamy',
            'blocks' => [
                '<p>Nový sloupec může zpočátku přijmout <code>NULL</code>. Nejprve ověřte, že předchozí verze dál zapisuje a nová umí vykreslit knihu bez vydavatele. Povinnou hodnotu vyžadujte až po doplnění starých dat a úpravě všech míst, která zapisují.</p>',
            ],
        ],
        'co-overuji-po-prepnuti' => [
            'title' => 'Co ověřuji po přepnutí',
            'blocks' => [
                '<p>Vyzkouším detail starší knihy, uložení nové i import přes konzoli. Odpověď z endpointu pro kontrolu dostupnosti mi žádný z těchto zápisů neověří. Pokračuje-li starší worker v práci, může stále používat předchozí verzi kódu. Zkontrolujte také <a href="' . e($urls->path('documentation.messages')) . '">verzi zpráv ve frontě</a>.</p>',
            ],
        ],
        'kdyz-se-vracite-k-puvodni-verzi' => [
            'title' => 'Když se vracíte k původní verzi',
            'blocks' => [
                '<p>Přepnutí zdrojových souborů zpět ponechá databázi po migraci. Předem ověřte, zda starší aplikace změněné schéma přečte. Po neúspěšné migraci si zkontrolujte provedené změny přímo v databázi.</p>',
            ],
        ],
        'co-zustane-po-smazani-stare-verze' => [
            'title' => 'Co zůstane po smazání staré verze',
            'blocks' => [
                '<p>Při nasazení do nového adresáře si zkusím stáhnout PDF nahrané ještě před přepnutím. Pokud funguje detail knihy a příloha chybí, začnu u cesty do <code>storage/uploads</code>. Obnovení databáze mi vrátí údaj o souboru, samotné PDF musím mít v záloze zvlášť.</p><p>Předchozí procesy mohou mít rozpracovaný <a href="' . e($urls->path('documentation.chunked-uploads')) . '">přenos po částech</a>. Při změně úložiště počítejte i s nimi. Na rozdíl od vygenerovaných náhledů se přijaté části z databáze znovu nesestaví.</p>',
            ],
        ],
        'kontrola-prostredi-na-cilovem-serveru' => [
            'title' => 'Kontrola prostředí na cílovém serveru',
            'blocks' => [
                '<p>Pokud závislosti připravuji jinde, na serveru s Composerem si můžu ještě ověřit, že místní PHP a rozšíření splňují požadavky nainstalovaných balíčků.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/production-deployment/kontrola-prostredi-na-cilovem-serveru.txt'),
                ],
                '<p>Příkaz kontroluje PHP, pod kterým jste spustili Composer. Na <a href="' . e($urls->path('documentation.shared-hosting')) . '">sdíleném hostingu</a> může web běžet s jinou verzí.</p>',
            ],
        ],
    ],
];
