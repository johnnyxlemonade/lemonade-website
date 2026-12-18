<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Komponenty',
    'intro' => 'Drobečková navigace se zobrazuje v layoutu, její položky ale závisejí na konkrétní stránce. U takových částí webu se mi osvědčilo oddělit přípravu dat od jejich vykreslení.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/components.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'vestavene-komponenty' => [
            'title' => 'Vestavěné komponenty',
            'blocks' => [
                '<p>Konstruktor může přijmout <code>Lemonade\\Framework\\Component\\ComponentRegistry</code>. Registr už obsahuje komponenty pro drobečkovou navigaci, stránkování a metadata.</p>',
                [
                    'file' => 'Přístup přes ComponentRegistry',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/components/vestavene-komponenty.txt'),
                ],
            ],
        ],
        'vlastni-navigace' => [
            'title' => 'Vlastní navigace',
            'blocks' => [
                '<p>Soubor <code>Components.yaml</code> zařaďte do části <code>http</code> v manifestu. Jméno <code>navigation</code> propojuje konfiguraci s místem, které si komponentu vyžádá.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Components.yaml</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">NavigationComponent.php</button><button type="button" aria-controls="files-1-1-file-2" aria-pressed="false">Použití</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Components.yaml',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/components/Components.yaml.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'NavigationComponent.php',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/components/NavigationComponent.php.txt'),
                ],
                '</div><div id="files-1-1-file-2">',
                [
                    'file' => 'Použití',
                    'id' => 'files-1-1-code-2',
                    'code' => $examples->load('documentation/components/vlastni-navigace.txt'),
                ],
                '</div></div>',
            ],
        ],
        'kde-se-objevi-html' => [
            'title' => 'Kde se objeví HTML',
            'blocks' => [
                '<p>Ukázková komponenta vrací pole. Předejte ho šabloně například pod názvem <code>items</code>. Výsledný seznam odkazů může mít v záhlaví jinou podobu než v patičce, přesto budou obě místa číst stejná data.</p>',
            ],
        ],
        'drobeckova-navigace-na-detailu' => [
            'title' => 'Drobečková navigace na detailu',
            'blocks' => [
                '<p>Knihu můžeme zobrazit ve více rubrikách. Proto cestu k ní poskládám z údajů, které mám v aplikaci, a komponentě předám hotové názvy a adresy.</p>',
                [
                    'file' => 'Cesta ke knize',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/components/drobeckova-navigace-na-detailu.txt'),
                ],
                '<p>Poslední položku označí renderer jako aktuální. Ošetří také texty a strukturovaná data pro <code>BreadcrumbList</code>. Názvy rout v ukázce si určuje aplikace.</p>',
            ],
        ],
        'jedna-cesta' => [
            'title' => 'Drobečková navigace v HTML a JSON-LD',
            'blocks' => [
                '<p>Knihu můžete zařadit do několika rubrik. Když se rozhodnete, pod kterou ji v detailu ukážete, byla by škoda rozhodovat o tom znovu při sestavování strukturovaných dat.</p>',
                [
                    'file' => 'CatalogNavigation.php',
                    'id' => 'practice-jedna-cesta-1',
                    'code' => $examples->load('documentation/components/CatalogNavigation.php.txt'),
                ],
                '<p>Do <code>$this-&gt;breadcrumbs</code> si nechám předat <code>BreadcrumbComponent</code>. Výsledek <code>bookTrail()</code> použiju dvakrát. V HTML nechám název knihy bez odkazu. Do JSON-LD doplním její úplnou adresu z <code>$canonical</code>. Ostatní položky tady mají cestu od kořene webu, takže k nim přidám doménu s protokolem z <code>$origin</code>.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="practice-jedna-cesta-3-file-0" aria-pressed="true">header.php</button><button type="button" aria-controls="practice-jedna-cesta-3-file-1" aria-pressed="false">BookStructuredData.php</button></div><div id="practice-jedna-cesta-3-file-0">',
                [
                    'file' => 'header.php',
                    'id' => 'practice-jedna-cesta-3-code-0',
                    'code' => $examples->load('documentation/components/header.php.txt'),
                ],
                '</div><div id="practice-jedna-cesta-3-file-1">',
                [
                    'file' => 'BookStructuredData.php',
                    'id' => 'practice-jedna-cesta-3-code-1',
                    'code' => $examples->load('documentation/components/BookStructuredData.php.txt'),
                ],
                '</div></div>',
                '<p>Tady je bez adresy vždycky jen poslední položka. Pokud máte uprostřed cesty třeba název oddělení bez odkazu, určete aktuální stránku podle pořadí. Samotné <code>url() === null</code> už ji nerozliší.</p>',
            ],
        ],
        'vlastni-hlavicka' => [
            'title' => 'Kdy upravit výchozí metadata',
            'blocks' => [
                '<p>U detailu knihy začínám názvem, anotací a adresou obálky. Zkuste si pak otevřít zdrojový kód stránky. Jestli v něm najdete všechno, co potřebujete, vlastní sekci bych vůbec nepsal.</p>',
                '<p>Někdy potřebujete přesně určit, které značky se mají do hlavičky dostat. Třeba když aplikace běží bez CMS a ve výchozí sekci máte uvedený jeho název jako generátor. V takovém případě můžete vyměnit jen sekci <code>Meta</code> a ostatní nechat na komponentě.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="practice-vlastni-hlavicka-2-file-0" aria-pressed="true">partials/meta.php</button><button type="button" aria-controls="practice-vlastni-hlavicka-2-file-1" aria-pressed="false">DocumentSection.php</button></div><div id="practice-vlastni-hlavicka-2-file-0">',
                [
                    'file' => 'partials/meta.php',
                    'id' => 'practice-vlastni-hlavicka-2-code-0',
                    'code' => $examples->load('documentation/components/meta.php.txt'),
                ],
                '</div><div id="practice-vlastni-hlavicka-2-file-1">',
                [
                    'file' => 'DocumentSection.php',
                    'id' => 'practice-vlastni-hlavicka-2-code-1',
                    'code' => $examples->load('documentation/components/DocumentSection.php.txt'),
                ],
                '</div></div>',
                '<p>Předpokládám, že do šablony posíláte hotová <code>MetaData</code> v proměnné <code>$data</code> a stav odpovědi v <code>$status</code>. <code>make()</code> připraví výchozí sekce. V ukázce dávám <code>DocumentSection</code> pořadí 10 a vynechávám Dublin Core. Pokud ho využijete, řádek s <code>Dc</code> klidně vypusťte.</p>',
                '<p>Pohlídejte si, který objekt předáváte do <code>DocumentSection</code>. Komponenta doplňuje výchozí hodnoty do kopie <code>MetaData</code>. V ukázce pracujeme s původním objektem, proto v něm musí být vyplněné i hodnoty jako <code>charset</code> a <code>viewport</code>.</p>',
                '<p>U <a href="' . e($urls->path('documentation.errors')) . '#jazyk-404">chyby 404</a> vynechávám náhledy pro sociální sítě. Už při sestavování dat nastavím <code>robots</code> na <code>noindex</code> a nechám <code>canonical</code> prázdný. Nakonec kontroluju i stav HTTP odpovědi. Samotný titulek „Kniha nenalezena“ ho nezmění.</p>',
            ],
        ],
        'co-kdyz-registr-vrati-jinou-komponentu' => [
            'title' => 'Co když registr vrátí jinou komponentu',
            'blocks' => [
                '<p>Když od komponenty potřebuji konkrétní metodu, vyžádám si ji přes <code>$components-&gt;get("navigation", NavigationComponent::class)</code>. Případná chyba v mapování se tak projeví už při získání komponenty.</p><p><code>pagination()</code> odvozuje výchozí stránku a adresu z aktuálního požadavku. Proto ji získávám až v controlleru nebo v šabloně. V době registrace provideru ještě stránka, pro kterou budu odkazy sestavovat, nemusí být známá.</p>',
            ],
        ],
    ],
];
