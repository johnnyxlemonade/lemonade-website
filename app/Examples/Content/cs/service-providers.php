<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Košík má umět spočítat cenu i bez databáze',
    'intro' => 'Když ověřuji výpočet ceny za tři kusy, potřebuji znát cenu jednoho. Nerad bych kvůli takovému testu zakládal produkt, ceník a zákaznickou skupinu.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Výměna ceníku" hidden><button type="button" aria-controls="variant-service-providery-0" aria-pressed="true">Výpočet</button><button type="button" aria-controls="variant-service-providery-1" aria-pressed="false">Test bez databáze</button></div><div id="variant-service-providery-0">',
        [
            'file' => 'Basket.php',
            'id' => 'variant-service-providery-0-code',
            'code' => $examples->load('examples/service-providers/Basket.php.txt'),
        ],
        '<p class="case-result">Košík si vyžádá cenu přes rozhraní <code>PriceList</code>. O zdroji ceny nic dalšího vědět nemusí.</p></div><div id="variant-service-providery-1">',
        [
            'file' => 'BasketTest.php',
            'id' => 'variant-service-providery-1-code',
            'code' => $examples->load('examples/service-providers/BasketTest.php.txt'),
        ],
        '<p class="case-result">Tři kusy po 1 250 haléřích dají <code>3750</code>. Pro výpočet stačí dvě instance, kontejner vůbec nespouštím.</p></div></div>',
    ],
    'topic' => 'documentation.dependency-injection',
    'links' => [
        [
            $urls->path('documentation.dependency-injection'),
            'Dependency injection v dokumentaci',
        ],
    ],
    'sections' => [
        'co-potrebuji-od-ceniku' => [
            'title' => 'Co potřebuji od ceníku',
            'blocks' => [
                '<p>Začnu jedinou metodou, kterou košík skutečně volá. V testu mi stačí pevná částka. V aplikaci ji pro každý kód dohledá konkrétní služba.</p>',
                [
                    'file' => 'app/Services/PriceList.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/service-providers/PriceList.php.txt'),
                ],
                [
                    'file' => 'app/Services/LocalPrices.php',
                    'id' => 'sample0-2',
                    'code' => $examples->load('examples/service-providers/LocalPrices.php.txt'),
                ],
            ],
        ],
        'registrace-sluzby' => [
            'title' => 'Registrace služby',
            'blocks' => [
                '<p>Třída <code>LocalPrices</code> implementuje rozhraní <code>PriceList</code>. Provider ji registruje pomocí <code>scoped()</code> a rozhraní nastaví jako její alias. Dvě služby ve stejném požadavku tak pracují se stejným ceníkem.</p>',
                [
                    'file' => 'app/Providers/PriceProvider.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/dependency-injection/PriceProvider.php.txt'),
                ],
            ],
        ],
        'nacteni-provideru' => [
            'title' => 'Načtení provideru',
            'blocks' => [
                '<p>Aby byl ceník dostupný na webu i v konzoli, uveďte <code>Providers</code> v části <code>shared</code> souboru <code>app/Config/Config.yaml</code>. Do seznamu providerů pak přidejte <code>PriceProvider</code>.</p>',
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/service-providers/Providers.yaml.txt'),
                ],
            ],
        ],
        'pouziti-v-aplikaci' => [
            'title' => 'Použití v aplikaci',
            'blocks' => [
                '<p>Košík vynásobí cenu za kus počtem položek. K výpočtu mu stačí metoda <code>amountInCents(string $sku): int</code> z rozhraní <code>PriceList</code>.</p>',
                [
                    'file' => 'app/Services/Basket.php',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/dependency-injection/Basket.php.txt'),
                ],
                '<p>Pokud později nahradíte místní ceník službou, která čte ceny z databáze, změní se registrace v provideru. Kód třídy <code>Basket</code> může zůstat stejný.</p>',
            ],
        ],
    ],
];
