<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Dependency injection',
    'intro' => 'I want to count how often the cart looks up the same price. I could instrument the cart, but the export uses the same price list. Where do their paths meet?',
    'links' => [
        [
            $urls->path('examples.service-providers'),
            'Example · Replacing a price list',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-container.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'co-si-kontejner-sestavi-sam' => [
            'title' => 'What the container can build',
            'blocks' => [
                '<p>In the <a href="' . e($urls->path('examples.service-providers')) . '">cart example</a>, <code>Basket</code> has one dependency. It asks <code>PriceList</code> for a unit price and does the arithmetic itself.</p>',
                [
                    'file' => 'app/Services/Basket.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/dependency-injection/Basket.php.txt'),
                ],
                '<p>The container can recursively resolve typed constructor dependencies for concrete classes. An interface like <code>PriceList</code> leaves the source of prices open. The <a href="' . e($urls->path('documentation.service-providers')) . '">provider</a> chooses it.</p>',
            ],
        ],
        'registrace-a-alias' => [
            'title' => 'Registration and aliases',
            'blocks' => [
                '<p>I use <code>LocalPrices</code> by default. Within one request I want the same instance whether a consumer asks for the interface or the class.</p>',
                [
                    'file' => 'app/Providers/PriceProvider.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/dependency-injection/PriceProvider.php.txt'),
                ],
                '<p><code>alias()</code> gives the definition another name. Its <code>LocalPrices</code> registration still determines lifetime. A string ID such as <code>prices</code> works too. The container rejects alias cycles when building the plan.</p>',
            ],
        ],
        'dekorator-v-praxi' => [
            'title' => 'Decorating a service',
            'blocks' => [
                '<p>To count every lookup, I open <code>register()</code> and add <code>decorate()</code> after the registration. The tabs show the wiring and counter class.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">Registration</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">CountingPrices.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">Checking within one request</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'Registration',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/dependency-injection/dekorator-v-praxi.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'CountingPrices.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/dependency-injection/CountingPrices.php.txt'),
                ],
                '</div><div id="files-2-1-file-2">',
                [
                    'file' => 'Checking within one request',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/dependency-injection/dekorator-v-praxi-2.txt'),
                ],
                '</div></div><p>The cart priced four items but asked for a unit price only twice. I’m counting method calls without changing the calculation in <code>Basket</code> or the lookup in <code>LocalPrices</code>.</p><p>The callback receives the current container and the service built so far. I pass <code>$inner</code> through. Resolving <code>PriceList</code> again inside its own decorator would lead straight back to it.</p><p>Decoration applies to the target, so resolving <code>LocalPrices::class</code> also returns the wrapper. Type constructors against <code>PriceList</code>. The decorator <code>CountingPrices</code> implements that interface without extending <code>LocalPrices</code>.</p>',
            ],
        ],
        'ktera-vrstva-prijde-na-radu-prvni' => [
            'title' => 'Which layer runs first?',
            'blocks' => [
                '<p>With a cache in the mix, what exactly should the counter measure? Two cart lookups can mean a single read from the source.</p><dl class="field-types"><dt><code>Counter 100, cache 50</code></dt><dd>The counter wraps the price list first, then the cache wraps the counter. The cache answers the second lookup. The count is one.</dd><dt><code>Cache 100, counter 50</code></dt><dd>The counter now sits on the outside and records both lookups, including the cache hit.</dd></dl><p>Decorators are built from highest to lowest priority, breaking ties in registration order. The last wrapper added receives the call first.</p><p>For reuse across providers I can pass a class name instead of a callback. Its constructor can request other services and receives the original price list in <code>decorate()</code>.</p>',
                [
                    'file' => 'Class-based registration',
                    'id' => 'sample3-4',
                    'code' => $examples->load('documentation/dependency-injection/ktera-vrstva-prijde-na-radu-prvni.txt'),
                ],
                '<p>Use <code>$builder-&gt;decorate(PriceList::class, CountPriceCalls::class, 100)</code> in the provider. Pick one registration style for each decorator.</p>',
            ],
        ],
        'kdy-dekorovat' => [
            'title' => 'Am I counting reads or calls from the cart?',
            'blocks' => [
                '<p>When I test the price list, I keep the SKU the same and change only the quantity. With an empty cache I expect one read from the price list for two calls from the cart.</p>',
                '<p>To see both numbers in one test, I put a counter on each side of the cache. Both are instances of <code>CountingPrices</code> from the earlier example. I can check the order before I register anything in the container.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="practice-kdy-dekorovat-2-file-0" aria-pressed="true">CachedPrices.php</button><button type="button" aria-controls="practice-kdy-dekorovat-2-file-1" aria-pressed="false">Two counters</button></div><div id="practice-kdy-dekorovat-2-file-0">',
                [
                    'file' => 'CachedPrices.php',
                    'id' => 'practice-kdy-dekorovat-2-code-0',
                    'code' => $examples->load('documentation/dependency-injection/CachedPrices.php.txt'),
                ],
                '</div><div id="practice-kdy-dekorovat-2-file-1">',
                [
                    'file' => 'Two counters',
                    'id' => 'practice-kdy-dekorovat-2-code-1',
                    'code' => $examples->load('documentation/dependency-injection/kdy-dekorovat.txt'),
                ],
                '</div></div>',
                '<p>My test fixture charges 1,250 cents for every item. You can substitute your own <code>PriceList</code>. The inner counter tells me how often I reached that price list. It can’t tell me how many SQL queries ran. If the price also depends on the customer or currency, the SKU alone is too narrow a cache key.</p>',
            ],
        ],
        'vyjimka-pro-jedinou-tridu' => [
            'title' => 'A binding for one class',
            'blocks' => [
                '<p>The cart needs local prices and the export needs supplier prices. Changing the alias would affect both, so I limit the binding to the constructor of <code>CatalogExport</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">Different prices for exports</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Parameter value</button><button type="button" aria-controls="files-4-1-file-2" aria-pressed="false">Configuration</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'Different prices for exports',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/dependency-injection/vyjimka-pro-jedinou-tridu.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Parameter value',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/dependency-injection/vyjimka-pro-jedinou-tridu-2.txt'),
                ],
                '</div><div id="files-4-1-file-2">',
                [
                    'file' => 'Configuration',
                    'id' => 'files-4-1-code-2',
                    'code' => $examples->load('documentation/dependency-injection/vyjimka-pro-jedinou-tridu-3.txt'),
                ],
                '</div></div><p><code>needs()</code> selects a dependency by type. <code>give()</code> accepts a service ID, object or factory. This override takes precedence for the target class alone.</p><p><code>parameter()</code> uses the exact constructor parameter name without the dollar sign. <code>value()</code> supplies a value and <code>config()</code> requests registered configuration. Parameter names don’t imply environment keys.</p>',
            ],
        ],
        'resolver-pro-middleware' => [
            'title' => 'When to change a dependency for just one class',
            'blocks' => [
                '<p>I want a custom error page for the catalogue, but I still need the default resolver to handle the exceptions it recognises. If I bind the interface to <code>NotFoundResolver</code> everywhere, what will the container pass to the constructor of <code>NotFoundResolver</code> itself?</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="practice-resolver-pro-middleware-1-file-0" aria-pressed="true">FrontendServiceProvider.php</button><button type="button" aria-controls="practice-resolver-pro-middleware-1-file-1" aria-pressed="false">NotFoundResolver.php</button></div><div id="practice-resolver-pro-middleware-1-file-0">',
                [
                    'file' => 'FrontendServiceProvider.php',
                    'id' => 'practice-resolver-pro-middleware-1-code-0',
                    'code' => $examples->load('documentation/dependency-injection/FrontendServiceProvider.php.txt'),
                ],
                '</div><div id="practice-resolver-pro-middleware-1-file-1">',
                [
                    'file' => 'NotFoundResolver.php',
                    'id' => 'practice-resolver-pro-middleware-1-code-1',
                    'code' => $examples->load('documentation/dependency-injection/NotFoundResolver.php.txt'),
                ],
                '</div></div>',
                '<p>With <code>when()</code> I change the binding only for <code>ErrorHandlingMiddleware</code>. When the container builds <code>NotFoundResolver</code>, it’s resolving a different class. The <code>$framework</code> argument gets the default implementation.</p>',
                '<p>The order of calls matters too. In the <a href="' . e($urls->path('documentation.errors')) . '#jazyk-404">404 example</a>, I ask the default resolver first. If it has a response ready, perhaps for an API client, I return it immediately. I only consider an HTML template if it returns <code>null</code>.</p>',
                '<p>For a price list, I want to count every call regardless of who asked for a price. That’s a good use of <code>decorate()</code>. For the resolver, the deciding factor is which class requested it.</p>',
            ],
        ],
        'vice-sluzeb-pod-jednou-znackou' => [
            'title' => 'Grouping services with tags',
            'blocks' => [
                '<p>Two packages export the catalog, one to CSV and one to XML. I don’t want to keep a second list of their classes where I run the exports.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-5-1-file-0" aria-pressed="true">In the providers</button><button type="button" aria-controls="files-5-1-file-1" aria-pressed="false">Running the exports</button></div><div id="files-5-1-file-0">',
                [
                    'file' => 'In the providers',
                    'id' => 'files-5-1-code-0',
                    'code' => $examples->load('documentation/dependency-injection/vice-sluzeb-pod-jednou-znackou.txt'),
                ],
                '</div><div id="files-5-1-file-1">',
                [
                    'file' => 'Running the exports',
                    'id' => 'files-5-1-code-1',
                    'code' => $examples->load('documentation/dependency-injection/vice-sluzeb-pod-jednou-znackou-2.txt'),
                ],
                '</div></div><p>Apply <code>tag()</code> to a registered service. A service can carry several tags, but the same pair can’t be registered twice. <code>singletonTagged()</code> registers and tags a singleton in one call.</p><p>Iterating over <code>tagged()</code> gives registration order and preserves each lifetime. I pass the active <code>$scope</code> to the function. PSR-11 itself only offers <code>get()</code> and <code>has()</code>.</p>',
            ],
        ],
        'zivotnost-sluzby' => [
            'title' => 'Service lifetime',
            'blocks' => [
                '<p>The counter must remember the first lookup but start the next request at zero. I chose <code>scoped()</code>. The lifetime includes the decorators.</p><dl class="field-types"><dt><code>set() and transient()</code></dt><dd>Each resolution builds the service and its decorators again.</dd><dt><code>scoped()</code></dt><dd>One instance per request, command or job. Unavailable directly from the root.</dd><dt><code>singleton()</code></dt><dd>The root retains the first result, potentially across many jobs in a worker.</dd><dt><code>instance()</code></dt><dd>Supply an existing object such as a client created outside Lemonade.</dd></dl><p>A singleton cannot retain a scoped service, even through factories or decorators. <a href="' . e($urls->path('documentation.service-lifetimes')) . '">Opening and closing a scope</a>.</p>',
            ],
        ],
        'kdyz-kontejner-nezna-hodnotu' => [
            'title' => 'When a type isn’t enough',
            'blocks' => [
                '<p>A <code>string</code> type won’t tell the container that this customer uses semicolon-delimited CSV. Sometimes a default argument is enough. To combine settings with another service I use a factory.</p>',
                [
                    'file' => 'Factory in a provider',
                    'id' => 'sample7-1',
                    'code' => $examples->load('documentation/dependency-injection/kdyz-kontejner-nezna-hodnotu.txt'),
                ],
                '<p>The constructor expects <code>ImportConfig $config</code> and <code>string $delimiter</code>. The factory supplies both. For autowiring, use bindings via <code>when()</code>.</p>',
            ],
        ],
        'co-se-da-zjistit-pred-spustenim' => [
            'title' => 'Inspecting the container before startup',
            'blocks' => [
                '<p>For a concrete class, <code>has()</code> may return <code>false</code> even though <code>get()</code> can build it. <code>has()</code> checks explicit definitions after resolving aliases. <code>isBound()</code> also accounts for aliases and existing shared instances.</p><p><code>compile()</code> builds a plan, leaving registrations open. <code>freeze()</code> freezes them. Check with <code>isFrozen()</code>. The kernel handles this between <code>register()</code> and <code>boot()</code>. Trying to decorate during <code>boot()</code> raises <code>ContainerFrozenException</code>.</p>',
            ],
        ],
    ],
];
