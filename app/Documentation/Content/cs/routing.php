<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Routing a URL',
    'intro' => 'Při změně adresy článku chci upravit její definici a dál používat stejný název routy ve všech šablonách.',
    'links' => [
        [
            $urls->path('examples.routing'),
            'Ukázka · Změna adresy',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/routing.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'pojmenovana-routa' => [
            'title' => 'Pojmenovaná routa',
            'blocks' => [
                '<p>Pro <code>GET /clanky/42</code> vybere router routu <code>article.show</code>. Část adresy na místě <code>{id}</code> předá metodě <code>ArticleController::detail()</code> jako argument <code>$id</code>.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/routing/Routing.php.txt'),
                ],
            ],
        ],
        'odkazy-v-sablone' => [
            'title' => 'Odkazy v šabloně',
            'blocks' => [
                '<p>V šabloně stačí znát název routy a ID článku. Pokud se cesta změní třeba na <code>/magazin/{id}</code>, odkaz bude dál fungovat bez úpravy šablony.</p>',
                [
                    'file' => 'PHP šablona',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/routing/odkazy-v-sablone.txt'),
                ],
                '<p>Mimo šablonu použijte službu <code>UrlGenerator</code>. Volání <code>$urls-&gt;route(\'article.show\', [\'id\' =&gt; 42, \'page\' =&gt; 2])</code> vrátí pro původní routu <code>/clanky/42?page=2</code>. Parametr <code>page</code> není součástí vzoru cesty, proto se připojí za otazník.</p>',
            ],
        ],
        'prepinac-jazyka' => [
            'title' => 'Jak odkázat na překlad stejné stránky',
            'blocks' => [
                '<p>Český seznam knih může mít adresu <code>/knihy</code>, anglický <code>/en/books</code>. Přidáním předpony <code>/en</code> byste návštěvníka poslali na <code>/en/knihy</code>. To je úplně jiná adresa.</p>',
                '<p>Oběma routám dávám společné jméno <code>catalog.index</code> a jazyk přidávám před něj. Díky tomu můžu změnit adresu v jednom jazyce a nechat přepínač na pokoji.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'practice-prepinac-jazyka-2',
                    'code' => $examples->load('documentation/routing/Routing.php-2.txt'),
                ],
                '<p>Ve jméně <code>cs.catalog.index</code> jsou dvě tečky. Rozděluju ho jen u té první. Zbytek patří k sobě, ať má název routy dvě části nebo pět.</p>',
                [
                    'file' => 'Z české kapitoly na anglickou',
                    'id' => 'practice-prepinac-jazyka-4',
                    'code' => $examples->load('documentation/routing/prepinac-jazyka.txt'),
                ],
                '<p>V controlleru už je pojmenovaná routa vybraná. Pro <code>cs.catalog.index</code> tak <code>$urls</code> typu <code>UrlGenerator</code> vrátí cestu <code>/en/books</code>. U detailu knihy předejte generátoru i parametry cílové routy.</p>',
                '<p>Knihu bych v databázi hledal podle jejího ID. Pokud má každý překlad vlastní slug, načtu ho pro cílový jazyk. Překlad nemusí být hotový. V takovém případě raději nabídnu odkaz na celý katalog a podle toho ho i pojmenuju.</p>',
            ],
        ],
        'poradi-podobnych-cest' => [
            'title' => 'Pořadí podobných cest',
            'blocks' => [
                '<p>Cesta <code>/clanky/novy</code> může odpovídat i vzoru <code>/clanky/{id}</code>. Pevnou cestu zaregistrujte dřív a u identifikátoru vymezte přípustné hodnoty.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/routing/Routing.php-3.txt'),
                ],
                '<p>Jde o alternativu k úvodní registraci. Při stejném názvu nebo shodné metodě a normalizované cestě by druhá registrace skončila chybou. Koncové lomítko novou routu nevytvoří.</p>',
            ],
        ],
        'skupina-rout' => [
            'title' => 'Skupina rout',
            'blocks' => [
                '<p>Společný začátek cesty můžete přesunout na skupinu. Z této skupiny vznikne adresa <code>/admin/dashboard</code>.</p>',
                [
                    'file' => 'Skupina administrace',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/routing/skupina-rout.txt'),
                ],
            ],
        ],
        'ciselne-id-a-pevna-cesta' => [
            'title' => 'Číselné ID a pevná cesta',
            'blocks' => [
                '<p>U detailu očekávám číselné ID. Nechám proto router rozhodnout už při porovnání adresy. Vzory pro detail a nový článek pak mohu číst samostatně.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">Číselné ID</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Povolené rubriky</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'Číselné ID',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/routing/ciselne-id-a-pevna-cesta.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Povolené rubriky',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/routing/ciselne-id-a-pevna-cesta-2.txt'),
                ],
                '</div></div><p>První varianta pustí <code>/clanky/42</code>, ale přeskočí <code>/clanky/novy</code>. Jestli je článek 42 skutečně uložený a viditelný, se rozhodne až při <a href="' . e($urls->path('examples.controllers')) . '">načtení článku</a>.</p>',
            ],
        ],
        'parametry-navic' => [
            'title' => 'Parametry navíc',
            'blocks' => [
                '<p>ID má ve vzoru své místo, přepínač náhledu ho nemá. Generátor proto druhou hodnotu připojí za otazník.</p>',
                [
                    'file' => 'Odkaz z controlleru',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/routing/parametry-navic.txt'),
                ],
                '<p>Jméno routy zůstane stejné i po <a href="' . e($urls->path('examples.routing')) . '">přesunu článků do magazínu</a>. Pro zpracování jinou metodou slouží vedle <code>getNamed()</code> například <code>postNamed()</code>, <code>patchNamed()</code> a <code>deleteNamed()</code>.</p>',
            ],
        ],
        'routy-z-balicku' => [
            'title' => 'Routy z balíčku',
            'blocks' => [
                '<p>Pokud balíček vlastní celý import, chci s ním připojit i jeho adresu. Třídu s routami přihlásím v provideru a přidám jí značku <code>RouteRegistrarInterface::class</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-6-1-file-0" aria-pressed="true">Registrace v provideru</button><button type="button" aria-controls="files-6-1-file-1" aria-pressed="false">ImportRoutes.php</button></div><div id="files-6-1-file-0">',
                [
                    'file' => 'Registrace v provideru',
                    'id' => 'files-6-1-code-0',
                    'code' => $examples->load('documentation/routing/routy-z-balicku.txt'),
                ],
                '</div><div id="files-6-1-file-1">',
                [
                    'file' => 'ImportRoutes.php',
                    'id' => 'files-6-1-code-1',
                    'code' => $examples->load('documentation/routing/ImportRoutes.php.txt'),
                ],
                '</div></div><p>Po routách aplikace se registrátory seřadí vzestupně podle priority a při shodě podle ID. Číslo 10 tedy přijde na řadu před 100. Dvěma registrátorům stejné ID dát nemůžu. Po uzavření registrace už router další cestu nepřijme.</p>',
            ],
        ],
    ],
];
