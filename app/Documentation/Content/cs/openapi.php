<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'OpenAPI a dokumentace API',
    'intro' => 'Když měním adresu endpointu, nechci stejnou úpravu dělat ještě v souboru se specifikací. Podklady pro generování OpenAPI proto čtu ze stejného registru jako samotné endpointy.',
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
        'dostupnost-dokumentace' => [
            'title' => 'Dostupnost dokumentace',
            'blocks' => [
                '<p>Ve výchozím nastavení je specifikace chráněná a HTML přehled vypnutý. K nastavení <code>Api.yaml</code> v části <code>config</code> můžete doplnit zobrazenou větev. Příklad ponechá oba výstupy přístupné ověřeným klientům.</p>',
                [
                    'file' => 'Výřez z Api.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/openapi/dostupnost-dokumentace.txt'),
                ],
            ],
        ],
        'kde-hledat-novou-cestu' => [
            'title' => 'Kde hledat novou cestu',
            'blocks' => [
                '<p>U výchozí předpony použijte následující adresy. Specifikace OpenAPI 3.1 uvádí společnou část v <code>servers.url</code>. V poli <code>paths</code> proto pro náhled článku hledejte <code>/articles/preview</code>.</p><dl class="field-types"><dt><code>/api/framework/openapi.json</code></dt><dd>Strojově čitelná specifikace.</dd><dt><code>/api/framework/docs</code></dt><dd>HTML přehled při zapnuté dokumentaci.</dd><dt><code>/api/framework/health</code></dt><dd>Samostatná kontrola dostupnosti.</dd></dl>',
            ],
        ],
        'chybejici-endpoint' => [
            'title' => 'Chybějící endpoint',
            'blocks' => [
                '<p>Běžná routa může odpovídat v JSON, aniž by byla součástí registru. Pokud v přehledu chybí, začněte <a href="' . e($urls->path('documentation.json-api')) . '#registrace-endpointu">registrací provideru</a> a jeho metadaty.</p>',
            ],
        ],
        'kontrola-nahledu-clanku-z-terminalu' => [
            'title' => 'Kontrola náhledu článku z terminálu',
            'blocks' => [
                '<p>Po přidání <a href="' . e($urls->path('documentation.json-api')) . '">náhledu článku</a> si ze specifikace vytáhnu jedinou operaci. Pro chráněnou specifikaci potřebuji přístupový token a pro tento výpis nástroj <code>jq</code>.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/openapi/kontrola-nahledu-clanku-z-terminalu.txt'),
                ],
                '<p>Do <code>BASE_URL</code> patří adresa aplikace bez <code>/api</code>. Výsledek <code>null</code> znamená, že v načtené specifikaci daná operace chybí. Pokud selže už <code>curl</code>, ověřte dostupnost samotné specifikace a <a href="' . e($urls->path('documentation.api-access')) . '">oprávnění klienta</a>.</p>',
            ],
        ],
    ],
];
