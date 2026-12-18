<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Je mezera platný titulek?',
    'intro' => 'Redaktor označí celý titulek, stiskne mezerník a otevře náhled. Klíč title v požadavku pořád je. V náhledu by ale nezbylo co zobrazit.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Prázdný titulek" hidden><button type="button" aria-controls="variant-json-api-0" aria-pressed="true">Text s mezerami</button><button type="button" aria-controls="variant-json-api-1" aria-pressed="false">Samé mezery</button><button type="button" aria-controls="variant-json-api-2" aria-pressed="false">Pole místo textu</button></div><div id="variant-json-api-0">',
        [
            'file' => 'POST /api/articles/preview',
            'id' => 'variant-json-api-0-code',
            'code' => $examples->load('examples/json-api/example.txt'),
        ],
        '<p class="case-result"><code>200 OK</code>. V odpovědi zbude titulek „Výlet“. Článek se při náhledu neukládá.</p></div><div id="variant-json-api-1">',
        [
            'file' => 'POST /api/articles/preview',
            'id' => 'variant-json-api-1-code',
            'code' => $examples->load('examples/json-api/example-2.txt'),
        ],
        '<p class="case-result"><code>422</code>. Po odstranění mezer je řetězec prázdný. Redaktor dostane zprávu „Chybí titulek“.</p></div><div id="variant-json-api-2">',
        [
            'file' => 'POST /api/articles/preview',
            'id' => 'variant-json-api-2-code',
            'code' => $examples->load('examples/json-api/example-3.txt'),
        ],
        '<p class="case-result"><code>422</code>. Typ kontroluji před voláním <code>trim()</code>, které očekává řetězec.</p></div></div>',
    ],
    'topic' => 'documentation.json-api',
    'links' => [
        [
            $urls->path('documentation.json-api'),
            'REST API v dokumentaci',
        ],
    ],
    'sections' => [
        'nahled-titulku' => [
            'title' => 'Náhled titulku',
            'blocks' => [
                '<p>Provider <code>PreviewEndpoints</code> registruje veřejný endpoint pro <code>POST /articles/preview</code>. Před tuto cestu přidá modul API společnou předponu z konfigurace.</p>',
                [
                    'file' => 'app/Api/PreviewEndpoints.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/json-api/PreviewEndpoints.php.txt'),
                ],
                '<p>Do části <code>http</code> v <code>Config.yaml</code> patří položka <code>Api</code>. S předponou <code>/api</code> a tímto providerem je výsledná adresa <code>/api/articles/preview</code>.</p>',
                [
                    'file' => 'app/Config/Api.yaml',
                    'id' => 'sample0-3',
                    'code' => $examples->load('documentation/json-api/Api.yaml.txt'),
                ],
            ],
        ],
        'co-z-titulku-zustane' => [
            'title' => 'Co z titulku zůstane',
            'blocks' => [
                '<p>V náhledu používám stejnou úpravu textu jako při uložení. Nejdřív ověřím typ a potom odstraním mezery. Pokud klíč <code>title</code> chybí nebo po odstranění mezer nezbude žádný text, vrátí chybu <code>422</code>.</p>',
                [
                    'file' => 'app/Controllers/PreviewController.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/json-api/PreviewController.php.txt'),
                ],
            ],
        ],
        'dva-pozadavky' => [
            'title' => 'Dva požadavky',
            'blocks' => [
                '<p>V první odpovědi bude stav <code>200</code> a titulek „Výlet“ bez okolních mezer. Druhý požadavek posílá prázdný objekt <code>{}</code>. Výsledkem je <code>422</code> a zpráva „Chybí titulek“.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/json-api/registrace-endpointu.txt'),
                ],
            ],
        ],
    ],
];
