<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Dependency injection',
    'intro' => 'Potřebuji zjistit, kolikrát se košík ptá na cenu stejného zboží. Mohl bych začít přidávat měření do košíku. Jenže stejný ceník používá i export a ten mě zajímá taky. Kde se ty dvě cesty potkávají?',
    'links' => [
        [
            $urls->path('examples.service-providers'),
            'Ukázka · Výměna ceníku',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-container.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'co-si-kontejner-sestavi-sam' => [
            'title' => 'Co si kontejner sestaví sám',
            'blocks' => [
                '<p>V <a href="' . e($urls->path('examples.service-providers')) . '">ukázce s košíkem</a> má <code>Basket</code> jedinou závislost. Přes rozhraní <code>PriceList</code> se zeptá na cenu položky. Zbytek výpočtu zvládne sám.</p>',
                [
                    'file' => 'app/Services/Basket.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/dependency-injection/Basket.php.txt'),
                ],
                '<p>Konkrétní třídu s dostupným konstruktorem umí kontejner vytvořit podle typů parametrů. Stejně pokračuje u jejich závislostí. Tomu se říká autowiring. U rozhraní <code>PriceList</code> ale musí někdo rozhodnout, odkud ceny přijdou. To rozhodnutí patří do <a href="' . e($urls->path('documentation.service-providers')) . '">provideru</a>.</p>',
            ],
        ],
        'registrace-a-alias' => [
            'title' => 'Registrace a alias',
            'blocks' => [
                '<p>Pro běžný provoz jsem vybral <code>LocalPrices</code>. V jednom požadavku chci mít jedinou instanci i tehdy, když ji jedna služba vyžádá pod rozhraním a jiná pod názvem třídy.</p>',
                [
                    'file' => 'app/Providers/PriceProvider.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/dependency-injection/PriceProvider.php.txt'),
                ],
                '<p><code>alias()</code> přidá další jméno téže definici. Životnost tedy pořád určuje registrace <code>LocalPrices</code>. Pokud jiný balíček očekává řetězcové ID, můžu mu stejnou službu nabídnout třeba jako <code>prices</code>. Kruhový odkaz mezi aliasy kontejner odmítne při sestavení plánu.</p>',
            ],
        ],
        'dekorator-v-praxi' => [
            'title' => 'Dekorátor v praxi',
            'blocks' => [
                '<p>Chci vidět každé volání ceníku. Do <code>register()</code> za předchozí registraci doplním <code>decorate()</code>. V první záložce je celé propojení, ve druhé třída, která počítá volání.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">Registrace</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">CountingPrices.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">Ověření v jednom požadavku</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'Registrace',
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
                    'file' => 'Ověření v jednom požadavku',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/dependency-injection/dekorator-v-praxi-2.txt'),
                ],
                '</div></div><p>Košík počítal cenu čtyř kusů, ale na cenu jednoho kusu se zeptal jen dvakrát. Měřím počet volání metody. Výpočet v <code>Basket</code> ani čtení cen v <code>LocalPrices</code> jsem kvůli tomu neměnil.</p><p>První argument callbacku je aktuální kontejner, druhý je dosud sestavená služba. Proto předávám dál <code>$inner</code>. Znovu si uvnitř dekorátoru vyžádat <code>PriceList</code> by znamenalo vrátit se k téže službě.</p><p>Pozor na alias. Dekorátor se připojí k cíli, takže i přes <code>LocalPrices::class</code> dostanu obalený objekt. Spotřebitelé by proto měli v konstruktoru požadovat <code>PriceList</code>. <code>CountingPrices</code> splňuje toto rozhraní, ale není potomkem <code>LocalPrices</code>.</p>',
            ],
        ],
        'ktera-vrstva-prijde-na-radu-prvni' => [
            'title' => 'Která vrstva přijde na řadu první',
            'blocks' => [
                '<p>Přidám-li ke stejnému ceníku ještě cache, musím si ujasnit, co vlastně počítám. Dvě žádosti o stejnou položku mohou znamenat dvě volání košíku a jediné čtení ze zdroje.</p><dl class="field-types"><dt><code>Počítadlo 100, cache 50</code></dt><dd>Nejdřív se kolem ceníku sestaví počítadlo, potom cache. Při druhém čtení odpoví cache sama. Počítadlo ukáže jedno volání.</dd><dt><code>Cache 100, počítadlo 50</code></dt><dd>Zvenčí je teď počítadlo. Zaznamená obě volání, přestože druhé už obslouží cache.</dd></dl><p>Kontejner skládá dekorátory od nejvyšší priority k nejnižší. Při shodě rozhodne pořadí registrace. Poslední přidaný obal dostane při volání metody slovo jako první.</p><p>Pokud chci registraci používat ve více providerech, můžu místo callbacku předat jméno třídy. Konstruktor si může vyžádat další služby. Původní ceník dostane zvlášť do <code>decorate()</code>.</p>',
                [
                    'file' => 'Alternativa k registraci callbackem',
                    'id' => 'sample3-4',
                    'code' => $examples->load('documentation/dependency-injection/ktera-vrstva-prijde-na-radu-prvni.txt'),
                ],
                '<p>V provideru pak stačí <code>$builder-&gt;decorate(PriceList::class, CountPriceCalls::class, 100)</code>. Obě varianty registrace ukazují totéž. Použijte jednu z nich.</p>',
            ],
        ],
        'kdy-dekorovat' => [
            'title' => 'Kolikrát se košík ptá na cenu?',
            'blocks' => [
                '<p>Při ladění ceníku si nechávám v testu dvakrát stejný kód zboží a měním jen množství. Začínám s prázdnou cache. Košík se zeptá na cenu dvakrát, do ceníku bych měl sáhnout jen jednou.</p>',
                '<p>Abych to viděl v jediném testu, dám jedno počítadlo pod cache a druhé nad ni. Obě jsou obyčejné instance <code>CountingPrices</code> z předchozí ukázky. Takhle si jejich pořadí ověřím ještě před registrací v kontejneru.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="practice-kdy-dekorovat-2-file-0" aria-pressed="true">CachedPrices.php</button><button type="button" aria-controls="practice-kdy-dekorovat-2-file-1" aria-pressed="false">Dvě měření</button></div><div id="practice-kdy-dekorovat-2-file-0">',
                [
                    'file' => 'CachedPrices.php',
                    'id' => 'practice-kdy-dekorovat-2-code-0',
                    'code' => $examples->load('documentation/dependency-injection/CachedPrices.php.txt'),
                ],
                '</div><div id="practice-kdy-dekorovat-2-file-1">',
                [
                    'file' => 'Dvě měření',
                    'id' => 'practice-kdy-dekorovat-2-code-1',
                    'code' => $examples->load('documentation/dependency-injection/kdy-dekorovat.txt'),
                ],
                '</div></div>',
                '<p>V testu stojí každá položka 1 250 haléřů. Klidně tu místo anonymní třídy použijte svůj <code>PriceList</code>. Vnitřní počítadlo měří volání zdrojového ceníku. Kolik přitom proběhlo SQL dotazů, z něj nevyčtu. A kdyby cenu ovlivňovala i měna nebo zákazník, samotné SKU by jako klíč nestačilo.</p>',
            ],
        ],
        'vyjimka-pro-jedinou-tridu' => [
            'title' => 'Výjimka pro jedinou třídu',
            'blocks' => [
                '<p>Košík má dál používat místní ceny. Pro export ale potřebuji ceník od dodavatele. Přepsáním aliasu bych změnil cenu i na webu. Vazbu proto omezím na konstruktor <code>CatalogExport</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">Jiný ceník pro export</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Hodnota parametru</button><button type="button" aria-controls="files-4-1-file-2" aria-pressed="false">Konfigurace</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'Jiný ceník pro export',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/dependency-injection/vyjimka-pro-jedinou-tridu.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Hodnota parametru',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/dependency-injection/vyjimka-pro-jedinou-tridu-2.txt'),
                ],
                '</div><div id="files-4-1-file-2">',
                [
                    'file' => 'Konfigurace',
                    'id' => 'files-4-1-code-2',
                    'code' => $examples->load('documentation/dependency-injection/vyjimka-pro-jedinou-tridu-3.txt'),
                ],
                '</div></div><p><code>needs()</code> vybírá závislost podle typu. Přes <code>give()</code> lze předat ID služby, objekt nebo továrnu. Tato vazba má pro zvolenou třídu přednost před běžnou registrací. Ostatní spotřebitelé dál dostanou původní ceník.</p><p><code>parameter()</code> používá přesné jméno argumentu konstruktoru bez znaku dolaru. <code>value()</code> předá hodnotu přímo, <code>config()</code> si vyžádá dříve registrovanou konfigurační službu. Z názvu parametru se žádný klíč v prostředí neodvozuje.</p>',
            ],
        ],
        'resolver-pro-middleware' => [
            'title' => 'Kdy omezit vazbu na jednu třídu',
            'blocks' => [
                '<p>Pro chybovou stránku katalogu potřebuji vlastní šablonu. Původní resolver se mi ale pořád hodí. Umí rozhodnout, jestli má výjimku zpracovat sám. Kdybych jeho rozhraní v kontejneru přesměroval na <code>NotFoundResolver</code> pro všechny, co by dostal do konstruktoru samotný <code>NotFoundResolver</code>?</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="practice-resolver-pro-middleware-1-file-0" aria-pressed="true">FrontendServiceProvider.php</button><button type="button" aria-controls="practice-resolver-pro-middleware-1-file-1" aria-pressed="false">NotFoundResolver.php</button></div><div id="practice-resolver-pro-middleware-1-file-0">',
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
                '<p>Přes <code>when()</code> změním vazbu jen pro <code>ErrorHandlingMiddleware</code>. Při sestavování <code>NotFoundResolver</code> už kontejner řeší jinou třídu, takže do <code>$framework</code> předá výchozí implementaci.</p>',
                '<p>Záleží i na pořadí volání. V <a href="' . e($urls->path('documentation.errors')) . '#jazyk-404">ukázce s chybou 404</a> se nejdřív zeptám původního resolveru. Pokud už připravil odpověď, třeba pro klienta API, vrátím ji rovnou. K výběru HTML šablony se dostanu, až když vrátí <code>null</code>.</p>',
                '<p>U ceníku chci měřit každé volání bez ohledu na to, kdo se ptá na cenu. Tam má smysl <code>decorate()</code>. U resolveru mi stačí vědět, která třída si o něj říká.</p>',
            ],
        ],
        'vice-sluzeb-pod-jednou-znackou' => [
            'title' => 'Více služeb pod jednou značkou',
            'blocks' => [
                '<p>Katalog exportuji do CSV a do XML. Každý formát dodává jiný balíček. V místě, kde spouštím všechny exporty, nechci udržovat druhý seznam těch samých tříd.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-5-1-file-0" aria-pressed="true">V providerech</button><button type="button" aria-controls="files-5-1-file-1" aria-pressed="false">Spuštění exportů</button></div><div id="files-5-1-file-0">',
                [
                    'file' => 'V providerech',
                    'id' => 'files-5-1-code-0',
                    'code' => $examples->load('documentation/dependency-injection/vice-sluzeb-pod-jednou-znackou.txt'),
                ],
                '</div><div id="files-5-1-file-1">',
                [
                    'file' => 'Spuštění exportů',
                    'id' => 'files-5-1-code-1',
                    'code' => $examples->load('documentation/dependency-injection/vice-sluzeb-pod-jednou-znackou-2.txt'),
                ],
                '</div></div><p>Značku <code>tag()</code> dostane už registrovaná služba. Jedna služba může mít více značek, stejnou dvojici však kontejner podruhé nepřijme. <code>singletonTagged()</code> spojí registraci singletonu a přidání značek.</p><p>Při průchodu přes <code>tagged()</code> dostanu služby v pořadí registrace a každá si zachová svoji životnost. V ukázce proto předávám funkci aktivní <code>$scope</code>. Samotné rozhraní PSR-11 poskytuje jen <code>get()</code> a <code>has()</code>.</p>',
            ],
        ],
        'zivotnost-sluzby' => [
            'title' => 'Životnost služby',
            'blocks' => [
                '<p>U počítadla ceníku potřebuji, aby druhé volání ještě vidělo první a následující požadavek začal na nule. Proto jsem použil <code>scoped()</code>. Životnost se vztahuje na celou službu včetně dekorátorů.</p><dl class="field-types"><dt><code>set() a transient()</code></dt><dd>Při každém vyžádání se služba sestaví znovu. U třídy vznikne nový objekt i s dekorátory.</dd><dt><code>scoped()</code></dt><dd>Jedna instance uvnitř požadavku, příkazu nebo úlohy. Z kořenového kontejneru ji přímo nezískáte.</dd><dt><code>singleton()</code></dt><dd>První výsledek si podrží kořenový kontejner. Ve workeru může přežít mnoho úloh.</dd><dt><code>instance()</code></dt><dd>Předáte objekt, který už máte. Využijete to třeba u klienta vytvořeného mimo framework.</dd></dl><p>Singleton si nesmí ponechat službu z konkrétního požadavku. Kontejner hlídá i nepřímou závislost přes továrnu nebo dekorátor. <a href="' . e($urls->path('documentation.service-lifetimes')) . '">Jak se otevírá a uzavírá kontext</a>.</p>',
            ],
        ],
        'kdyz-kontejner-nezna-hodnotu' => [
            'title' => 'Když kontejner nezná hodnotu',
            'blocks' => [
                '<p>Pokud zákazník posílá CSV se středníkem, z typu <code>string</code> to kontejner nevyčte. Někdy stačí výchozí hodnota v konstruktoru. Když potřebuji při sestavení spojit vlastní nastavení a další službu, použiji továrnu.</p>',
                [
                    'file' => 'Továrna v provideru',
                    'id' => 'sample7-1',
                    'code' => $examples->load('documentation/dependency-injection/kdyz-kontejner-nezna-hodnotu.txt'),
                ],
                '<p>Příklad předpokládá konstruktor s parametry <code>ImportConfig $config</code> a <code>string $delimiter</code>. Tady se o předání argumentů stará přímo továrna. Při automatickém sestavení stejné třídy bych použil vazby přes <code>when()</code>.</p>',
            ],
        ],
        'co-se-da-zjistit-pred-spustenim' => [
            'title' => 'Co se dá zjistit před spuštěním',
            'blocks' => [
                '<p>U konkrétní třídy může <code>has()</code> vrátit <code>false</code>, a přesto ji <code>get()</code> sestaví podle konstruktoru. <code>has()</code> kontroluje explicitní definici po vyhodnocení aliasu. <code>isBound()</code> na kontejneru zohledňuje i alias a již dostupnou sdílenou instanci.</p><p><code>compile()</code> sestaví plán z dosavadních definic. Pořád je možné přidat další. Teprve <code>freeze()</code> registraci uzavře. Stav ukáže <code>isFrozen()</code>. V běžné aplikaci tyto kroky obstará jádro mezi <code>register()</code> a <code>boot()</code>. Pokud se až v <code>boot()</code> pokusím přidat dekorátor, dostanu <code>ContainerFrozenException</code>.</p>',
            ],
        ],
    ],
];
