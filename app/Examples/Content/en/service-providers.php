<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Calculating a cart total without a database',
    'intro' => 'To check the total for three items I only need a unit price. I’d rather skip setting up a product, price list and customer group for this test.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Replacing a price list" hidden><button type="button" aria-controls="variant-service-providery-0" aria-pressed="true">Calculation</button><button type="button" aria-controls="variant-service-providery-1" aria-pressed="false">Test without a database</button></div><div id="variant-service-providery-0">',
        [
            'file' => 'Basket.php',
            'id' => 'variant-service-providery-0-code',
            'code' => $examples->load('examples/service-providers/Basket.php.txt'),
        ],
        '<p class="case-result">The cart requests a price through <code>PriceList</code>. It doesn’t need to know where the price comes from.</p></div><div id="variant-service-providery-1">',
        [
            'file' => 'BasketTest.php',
            'id' => 'variant-service-providery-1-code',
            'code' => $examples->load('examples/service-providers/BasketTest.php.txt'),
        ],
        '<p class="case-result">Three units at 1,250 minor units each give <code>3750</code>. Two objects are enough. I don’t start the container.</p></div></div>',
    ],
    'topic' => 'documentation.dependency-injection',
    'links' => [
        [
            $urls->path('documentation.dependency-injection'),
            'Dependency injection documentation',
        ],
    ],
    'sections' => [
        'co-potrebuji-od-ceniku' => [
            'title' => 'What the cart needs',
            'blocks' => [
                '<p>I start with the one method the cart calls. A fixed price works for the test. In the application a service looks up each product code.</p>',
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
            'title' => 'Registering the service',
            'blocks' => [
                '<p>Class <code>LocalPrices</code> implements <code>PriceList</code>. The provider registers it with <code>scoped()</code> and aliases the interface to it. Two consumers in the same request share the price list.</p>',
                [
                    'file' => 'app/Providers/PriceProvider.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/dependency-injection/PriceProvider.php.txt'),
                ],
            ],
        ],
        'nacteni-provideru' => [
            'title' => 'Loading the provider',
            'blocks' => [
                '<p>For web and console access, list <code>Providers</code> under <code>shared</code> in <code>app/Config/Config.yaml</code>. Then add <code>PriceProvider</code> to the providers.</p>',
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/service-providers/Providers.yaml.txt'),
                ],
            ],
        ],
        'pouziti-v-aplikaci' => [
            'title' => 'Using the price list',
            'blocks' => [
                '<p>The cart multiplies the unit price by the quantity. It only needs <code>amountInCents(string $sku): int</code> from <code>PriceList</code>.</p>',
                [
                    'file' => 'app/Services/Basket.php',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/dependency-injection/Basket.php.txt'),
                ],
                '<p>To read prices from a database later, change the provider registration. The <code>Basket</code> class can stay as it is.</p>',
            ],
        ],
    ],
];
