<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Chyby a výjimky',
    'intro' => 'Odpověď 404 může být očekávaným výsledkem hledání i známkou chybějící routy. Samotný stavový kód mi ještě neřekne, jestli se controller vůbec spustil.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Http/Middleware/ErrorHandlingMiddleware.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'kde-skoncil-pozadavek' => [
            'title' => 'Kde skončil požadavek',
            'blocks' => [
                '<p>Porovnejte metodu a cestu s definicí routy. Pokud se akce spustila, ověřte, co vrátil dotaz. Výslovné vrácení odpovědi s kódem <code>404</code> je běžná větev programu. Při výjimce zvolí další postup middleware podle druhu chyby.</p>',
                [
                    'file' => 'Chybějící kniha v běžné akci',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/errors/kde-skoncil-pozadavek.txt'),
                ],
            ],
        ],
        'jazyk-404' => [
            'title' => 'V jakém jazyce vrátit chybu 404',
            'blocks' => [
                '<p>Zkuste v anglickém katalogu otevřít odkaz na knihu, kterou už knihkupectví nenabízí. I zprávu o tom, že ji nemáte v nabídce, bych čekal v angličtině. Jenže podle čeho jazyk vybrat, když router žádnou stránku nenašel?</p>',
                '<p>Pokud máte češtinu na <code>/</code> a angličtinu pod <code>/en/</code>, stačí se podívat na první část cesty. Čtu ji z požadavku, který právě zpracovávám. Při volání kernelu z příkazové řádky se jeho adresa do <code>$_SERVER</code> vůbec nemusí dostat.</p>',
                '<p><code>ErrorHandlingMiddleware</code> předá požadavek i výjimku metodě <code>resolve()</code>. V téhle ukázce potřebujete ještě šablonu <code>errors.404</code>, která podle proměnné <code>$locale</code> vybere překlad.</p>',
                [
                    'file' => 'app/Http/NotFoundResolver.php',
                    'id' => 'practice-jazyk-404-3',
                    'code' => $examples->load('documentation/errors/NotFoundResolver.php.txt'),
                ],
                '<p>Do testu obvykle přidám ještě dvě adresy. U <code>/enough</code> by se projevila kontrola pouhých tří znaků. U <code>/missing?next=/en/</code> zase hledání v celé adrese včetně parametrů. Obě stránky mají zůstat česky.</p>',
                '<p>Když controller rovnou vrátí odpověď se stavem 404, žádná výjimka nevznikne a tenhle kód se nespustí. Pro smazanou knihu, u které chci stejnou stránku jako u neznámé adresy, můžu v akci vyhodit <code>NotFoundHttpException::create()</code>.</p>',
                '<p><a href="' . e($urls->path('documentation.dependency-injection')) . '#resolver-pro-middleware">Jak předat middleware vlastní resolver</a> a <a href="' . e($urls->path('documentation.lifecycle')) . '#test-jazyka">jak otestovat obě jazykové verze</a>.</p>',
            ],
        ],
        'kdyz-chyba-vznikne-v-api' => [
            'title' => 'Když chyba vznikne v API',
            'blocks' => [
                '<p>U registrovaného endpointu může neočekávaná výjimka vrátit <code>application/problem+json</code>. Podrobnosti o místě chyby hledejte v logu. Běžnou HTML routu mimo API samotná hlavička <code>Accept: application/json</code> na takový endpoint nezmění.</p>',
            ],
        ],
        'stejna-sluzba-v-konzoli' => [
            'title' => 'Stejná služba v konzoli',
            'blocks' => [
                '<p>Neošetřenou výjimku zapíše konzole na <code>stderr</code> a skončí s kódem <code>1</code>. U databázové fronty záleží také na tom, zda měl worker stále platnou rezervaci. <a href="' . e($urls->path('features.error-handling')) . '#boundary">Vyzkoušet čtyři situace</a>.</p>',
            ],
        ],
        'proc-v-chybovem-logu-nic-neni' => [
            'title' => 'Proč v chybovém logu nic není',
            'blocks' => [
                '<p>Odkaz ze starého katalogu vede na smazanou knihu. I kdyby na něj během dne přišlo několik tisíc čtenářů, v souboru <code>error-</code> po něm nemusí být ani stopa. <code>ErrorHandlingMiddleware</code> vynechává při zápisu chyb jak <code>RouteNotFoundException</code>, tak <code>NotFoundHttpException</code>.</p><p>Pro dohledání nefunkčních odkazů začínám v přístupovém logu serveru. U neošetřené výjimky hledám v <a href="' . e($urls->path('documentation.diagnostics')) . '">chybovém logu aplikace</a> třídu výjimky, soubor a číslo řádku.</p>',
            ],
        ],
    ],
];
