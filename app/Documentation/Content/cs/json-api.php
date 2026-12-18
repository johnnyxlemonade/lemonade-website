<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'REST API',
    'intro' => 'Pro jediný odkaz na data článku si vystačím s běžnou routou. Jakmile má endpoint získat vlastní přístupová pravidla a objevit se v OpenAPI, registruji ho přes provider.',
    'links' => [
        [
            $urls->path('examples.json-api'),
            'Ukázka · Prázdný titulek',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/api-flow.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'odpoved-controlleru' => [
            'title' => 'Odpověď controlleru',
            'blocks' => [
                '<p>Controller má v konstruktoru službu <code>Lemonade\\Framework\\Http\\Response\\Responses</code>. Když <code>find()</code> najde článek, dostane ho klient v poli <code>data</code>. Pokud vrátí <code>null</code>, druhý argument <code>json()</code> nastaví stav <code>404</code>.</p>',
                [
                    'file' => 'Ukázka akce',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/json-api/odpoved-controlleru.txt'),
                ],
            ],
        ],
        'stavy-a-popis-api' => [
            'title' => 'Stavy a popis API',
            'blocks' => [
                '<p>Při vytvoření záznamu se běžně vrací <code>201</code>, při chybě validace <code>422</code>. Hlavičkou <code>Accept</code> klient říká, jaký formát odpovědi očekává. <code>Content-Type</code> popisuje formát těla konkrétního požadavku nebo odpovědi.</p><p>Pro samotnou odpověď v JSON stačí běžná routa. Pokud má být endpoint součástí popisu OpenAPI a má mít vlastní přístupová pravidla, zaregistrujte jeho provider v <code>Api.yaml</code>. Postup ukazuje <a href="' . e($urls->path('examples.json-api')) . '">náhled článku</a>.</p>',
            ],
        ],
        'registrace-endpointu' => [
            'title' => 'Registrace endpointu',
            'blocks' => [
                '<p>Do <code>http</code> v manifestu přidejte <code>Api</code>. Ukázka propojuje registraci s konkrétním controllerem a požadavkem. Cesta v provideru už neobsahuje společnou předponu <code>/api</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">Api.yaml</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">PreviewEndpoints.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">PreviewController.php</button><button type="button" aria-controls="files-2-1-file-3" aria-pressed="false">Terminál</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'Api.yaml',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/json-api/Api.yaml.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'PreviewEndpoints.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/json-api/PreviewEndpoints.php.txt'),
                ],
                '</div><div id="files-2-1-file-2">',
                [
                    'file' => 'PreviewController.php',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/json-api/PreviewController.php.txt'),
                ],
                '</div><div id="files-2-1-file-3">',
                [
                    'file' => 'Terminál',
                    'id' => 'files-2-1-code-3',
                    'code' => $examples->load('documentation/json-api/registrace-endpointu.txt'),
                ],
                '</div></div>',
            ],
        ],
        'jak-overit-vysledek' => [
            'title' => 'Jak ověřit výsledek',
            'blocks' => [
                '<p>První požadavek vrátí očištěný titulek se stavem <code>200</code>. Prázdný objekt vyvolá v controlleru odpověď <code>422</code>. Pokud obě volání skončí <code>404</code>, ověřte předponu, registraci provideru a metodu POST. U neošetřené výjimky použije registrovaný endpoint <a href="' . e($urls->path('documentation.errors')) . '">Problem Details</a>.</p>',
            ],
        ],
        'proc-se-akce-vubec-nezavolala' => [
            'title' => 'Proč se akce vůbec nezavolala',
            'blocks' => [
                '<p>U náhledu článku rozlišuji dvě situace. Pokud do akce dorazí prázdný titulek, o podobě chyby rozhoduje <code>PreviewController</code>. Když pod <code>/api</code> ručně doplním routu se stejnou adresou a jiným controllerem, požadavek může skončit už při kontrole routy.</p><p>Middleware porovnává název routy, metodu, vzor cesty a cílovou akci se záznamem v <code>ApiEndpointRegistry</code>. Při hledání chyby proto porovnávám registraci v provideru s tím, co se skutečně objevilo v <a href="' . e($urls->path('documentation.openapi')) . '">OpenAPI</a>. Běžnou JSON routu bez registrace nechávám mimo vyhrazenou předponu API.</p>',
            ],
        ],
    ],
];
