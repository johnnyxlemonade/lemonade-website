<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CORS a OPTIONS',
    'intro' => 'Z klienta na jiné doméně může prohlížeč před samotným voláním API poslat ještě OPTIONS. Při hledání chyby začínám právě touto odpovědí.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Http/Middleware/CorsMiddleware.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'povoleny-puvod' => [
            'title' => 'Povolený původ',
            'blocks' => [
                '<p>Pro příklad čte data aplikace na <code>https://katalog.example.org</code>. Do části <code>http</code> v manifestu přidejte <code>Cors</code>. Původ zahrnuje protokol, hostitele a případný port.</p>',
                [
                    'file' => 'app/Config/Cors.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/cors/Cors.yaml.txt'),
                ],
            ],
        ],
        'kontrola-v-prohlizeci' => [
            'title' => 'Kontrola v prohlížeči',
            'blocks' => [
                '<p>V panelu Síť porovnejte hlavičku <code>Origin</code> s povolenou adresou. V odpovědi na předběžný požadavek hledejte <code>Access-Control-Allow-Origin</code> a povolené metody. Nepovolený původ může u předběžného požadavku skončit stavem <code>403</code>.</p>',
            ],
        ],
        'hranice-kontroly' => [
            'title' => 'Hranice kontroly',
            'blocks' => [
                '<p>CORS řídí přístup skriptu v prohlížeči k odpovědi. Kdo smí data získat, určuje <a href="' . e($urls->path('documentation.api-access')) . '">ověření klienta a oprávnění endpointu</a>.</p>',
            ],
        ],
        'proc-vidim-v-siti-dve-volani' => [
            'title' => 'Proč vidím v síti dvě volání',
            'blocks' => [
                '<p>Když skript posílá hlavičku <code>Authorization</code> na jinou doménu, může prohlížeč nejprve ověřit, zda mu to server dovolí. Takhle si nasimuluji první požadavek bez skutečného tokenu.</p>',
                [
                    'file' => 'Předběžný požadavek na lokální server',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/cors/proc-vidim-v-siti-dve-volani.txt'),
                ],
                '<p>Pro povolený původ očekávám <code>204</code> a v odpovědi povolenou metodu i hlavičku. Vyměním-li původ za nepovolený, tento předběžný požadavek skončí <code>403</code>. U běžného požadavku z nepovolené adresy může aplikace odpovědět, ale prohlížeč odpověď skriptu nezpřístupní.</p>',
            ],
        ],
        'co-zmeni-prihlaseni-pres-cookie' => [
            'title' => 'Co změní přihlášení přes cookie',
            'blocks' => [
                '<p>Pro požadavky s přihlašovacími údaji musí být povolený původ uvedený výslovně. Kombinaci <code>allow_credentials</code> s původem <code>*</code> middleware odmítne. Pro práci s cookie zkontrolujte také <a href="' . e($urls->path('documentation.sessions')) . '">nastavení relace</a>.</p>',
            ],
        ],
    ],
];
