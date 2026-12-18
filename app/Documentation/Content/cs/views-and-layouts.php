<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Šablony a layouty',
    'intro' => 'U detailu článku píšu obsah stránky. Společný začátek dokumentu, navigaci a patičku nechávám v layoutu.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Ukázka · Odběr novinek',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/views.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'data-pro-sablonu' => [
            'title' => 'Data pro šablonu',
            'blocks' => [
                '<p>Pod názvem <code>articles.detail</code> hledá renderer soubor <code>app/Views/articles/detail.php</code>. Klíče ve druhém argumentu <code>render()</code> určují, které proměnné budou v šabloně dostupné. Tady to jsou <code>$title</code> a <code>$body</code>.</p>',
                [
                    'file' => 'Akce controlleru',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/views-and-layouts/data-pro-sablonu.txt'),
                ],
            ],
        ],
        'zobrazeni-obsahu' => [
            'title' => 'Zobrazení obsahu',
            'blocks' => [
                '<p>Funkce <code>e()</code> ošetří speciální znaky pro výpis do HTML. Značky v textu článku se tak zobrazí jako text. Společnou hlavičku a patičku stránek můžete přesunout do layoutu.</p>',
                [
                    'file' => 'app/Views/articles/detail.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/views-and-layouts/detail.php.txt'),
                ],
                '<p>Pokud potřebujete jen HTML jako řetězec, zavolejte <code>content()</code>. Metoda <code>render()</code> vrací celou HTTP odpověď.</p>',
            ],
        ],
        'predani-obsahu-do-layoutu' => [
            'title' => 'Předání obsahu do layoutu',
            'blocks' => [
                '<p>Následující variantou nahraďte jednoduchou šablonu detailu. Název sekce <code>content</code> musí být na obou místech stejný. Renderer nejprve zachytí výstup mezi <code>start()</code> a <code>end()</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">articles/detail.php</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">layouts/site.php</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'articles/detail.php',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/views-and-layouts/detail.php-2.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'layouts/site.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/views-and-layouts/site.php.txt'),
                ],
                '</div></div>',
            ],
        ],
        'opakovany-kus-sablony' => [
            'title' => 'Opakovaný kus šablony',
            'blocks' => [
                '<p>Pro řádek výpisu použijte <code>partial()</code>. Předávejte mu jen data, která skutečně potřebuje. Když stejný řádek přidáte do výsledků hledání, nemusí mít obě stránky shodný controller.</p>',
                [
                    'file' => 'V cyklu nad články',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/views-and-layouts/opakovany-kus-sablony.txt'),
                ],
            ],
        ],
        'co-uvidi-vnorena-sablona' => [
            'title' => 'Co uvidí vnořená šablona',
            'blocks' => [
                '<p>Když layout vypisuje název webu a detail potřebuje vlastní titulek, dám lokální hodnotu přímo do dat pro vykreslení. Ta má při shodě klíčů přednost. Na objektu <code>View</code> lze nastavit i dočasné hodnoty.</p>',
                [
                    'file' => 'Přímo na objektu View',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/views-and-layouts/co-uvidi-vnorena-sablona.txt'),
                ],
                '<p>První vykreslení uvidí „Náhled“, druhé „Katalog“. U <code>ViewRendererInterface</code> v controlleru vrací <code>render()</code> odpověď. Přímá práce s <code>View</code> v této ukázce vrací řetězec.</p>',
            ],
        ],
        'view-a-renderer' => [
            'title' => 'Odkaz na soubor a odkaz na stránku',
            'blocks' => [
                '<p>Na detailu knihy je obálka a pod ní odkaz zpátky do katalogu. Z pohledu prohlížeče jsou to dvě adresy. V aplikaci mě u obálky zajímá, kde leží soubor. U katalogu mi stačí znát jméno routy.</p>',
                [
                    'file' => 'app/Views/pages/book.php',
                    'id' => 'practice-view-a-renderer-1',
                    'code' => $examples->load('documentation/views-and-layouts/book.php.txt'),
                ],
                '<p>Přejmenujete-li cestu z <code>/knihy</code> na <code>/katalog</code>, při stejném názvu <code>catalog.index</code> nemusíte měnit šablonu. U obrázku bude <code>asset()</code> pořád hledat adresu podle zadané cesty k souboru.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="practice-view-a-renderer-3-file-0" aria-pressed="true">app/Config/Routing.php</button><button type="button" aria-controls="practice-view-a-renderer-3-file-1" aria-pressed="false">CatalogController.php</button></div><div id="practice-view-a-renderer-3-file-0">',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'practice-view-a-renderer-3-code-0',
                    'code' => $examples->load('documentation/views-and-layouts/Routing.php.txt'),
                ],
                '</div><div id="practice-view-a-renderer-3-file-1">',
                [
                    'file' => 'CatalogController.php',
                    'id' => 'practice-view-a-renderer-3-code-1',
                    'code' => $examples->load('documentation/views-and-layouts/CatalogController.php.txt'),
                ],
                '</div></div>',
                '<p>Občas stačí v testu vyrenderovat obyčejný nadpis a všechno vypadá v pořádku. Zkuste do stejné šablony přidat <code>url()</code>. Pokud se objeví <code>View helpers are not bound</code>, zkontrolujte, kudy šablonu voláte. Při přímém volání <code>View</code> můžete přeskočit přípravu pomocných služeb.</p>',
                '<p>Do controlleru si nechávám předat <code>ViewRendererInterface</code>. Když vracím celou HTTP odpověď, volám <code>render()</code>. Pro vložení detailu knihy do společného layoutu se hodí <code>content()</code>, protože vrací samotné HTML.</p>',
            ],
        ],
        'odkaz-aktivni-v-navigaci' => [
            'title' => 'Odkaz aktivní v navigaci',
            'blocks' => [
                '<p>Při přechodu na druhou stránku výpisu se změní parametry adresy. Název routy ale pořád znám. V šabloně mohu porovnat aktuální stránku přes <code>isRouteActive()</code> nebo cestu přes <code>isUrlActive()</code>.</p>',
                [
                    'file' => 'Navigace',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/views-and-layouts/odkaz-aktivni-v-navigaci.txt'),
                ],
                '<p><code>currentPath()</code> vrátí cestu, <code>currentQuery()</code> parametry. Pokud potřebuji adresu bez parametrů, použiji <code>currentUrl(false)</code>. U stylů a skriptů stačí <code>asset()</code>, které sestaví cestu od kořene webu.</p>',
            ],
        ],
    ],
];
