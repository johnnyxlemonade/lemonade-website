<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Controllery a odpovědi',
    'intro' => 'U akce controlleru mě zajímají dvě věci. Jaké hodnoty do ní přijdou z routy a co z ní dostane klient. Dlouhodobé závislosti jsou vidět v konstruktoru.',
    'links' => [
        [
            $urls->path('examples.controllers'),
            'Ukázka · Chybějící článek',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/controllers.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'vykresleni-stranky' => [
            'title' => 'Vykreslení stránky',
            'blocks' => [
                '<p>Kontejner předá controlleru službu <code>ViewRendererInterface</code> při jeho vytvoření. Hodnota <code>$id</code> přijde až při volání <code>detail()</code> z <a href="' . e($urls->path('documentation.routing')) . '">routy článku</a>. Šablona <code>articles.detail</code> ji dostane pod stejným jménem.</p>',
                [
                    'file' => 'app/Controllers/ArticleController.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/controllers/ArticleController.php.txt'),
                ],
            ],
        ],
        'volba-formatu' => [
            'title' => 'Volba formátu',
            'blocks' => [
                '<p>Metoda <code>render()</code> vrátí hotovou HTML stránku. Pro JSON, přesměrování nebo stažení souboru má framework samostatnou službu <code>Responses</code>.</p><p>V obou případech akce vrací <code>ResponseInterface</code> podle PSR-7. V ukázce <a href="' . e($urls->path('home')) . '#priklad">API pro články</a> vrací stejná metoda podle výsledku hledání buď článek, nebo chybu <code>404</code>.</p>',
            ],
        ],
        'po-ulozeni-formulare' => [
            'title' => 'Po uložení formuláře',
            'blocks' => [
                '<p>Po úspěšném zápisu přiřadím následující stránce vlastní adresu. Stav <code>303</code> řekne klientovi, že si ji má vyžádat přes GET. Obnovení detailu potom neodešle původní formulář.</p>',
                [
                    'file' => 'Po uložení článku',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/controllers/po-ulozeni-formulare.txt'),
                ],
            ],
        ],
        'pripad-bez-nalezeneho-zaznamu' => [
            'title' => 'Případ bez nalezeného záznamu',
            'blocks' => [
                '<p>U API můžete vrátit JSON se stavem <code>404</code>. U běžné stránky bude vhodnější HTML. Co se stane při neošetřené výjimce, popisuji v části <a href="' . e($urls->path('documentation.errors')) . '">Chyby a výjimky</a>.</p>',
            ],
        ],
        'proc-zalezi-na-jmenu-argumentu' => [
            'title' => 'Proč záleží na jménu argumentu',
            'blocks' => [
                '<p>U cesty <code>/clanky/{id}</code> vyhledává resolver parametr podle jména. Změním-li argument akce na <code>$articleId</code>, musím změnit i zástupný parametr v routě a v odkazech, které ji používají.</p>',
                [
                    'file' => 'Akce s požadavkem i ID',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/controllers/proc-zalezi-na-jmenu-argumentu.txt'),
                ],
                '<p>Na adrese <code>/clanky/42?bookmarks=1</code> přijde do akce číslo <code>42</code> a odpověď obsahuje <code>bookmarks</code> s hodnotou <code>true</code>. Jako vstupní bod může sloužit jen veřejná metoda výslovně přiřazená přes <code>ControllerAction::for()</code>.</p>',
            ],
        ],
        'ktere-sluzby-patri-do-konstruktoru' => [
            'title' => 'Které služby patří do konstruktoru',
            'blocks' => [
                '<p>Pokud se zobrazení článku vejde do jedné metody, konstruktoru stačí služba pro načtení článku a renderer. Když potřebuji stejný výběr také v exportu, přesunu jej do samostatné služby. Konzolový příkaz si pak může vyžádat tutéž službu bez vytváření HTTP požadavku. <a href="' . e($urls->path('documentation.dependency-injection')) . '">Jak kontejner sestavuje třídy</a>.</p>',
            ],
        ],
    ],
];
