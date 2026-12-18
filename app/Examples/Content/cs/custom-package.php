<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples, SiteAssets $assets): array => [
    'heading' => 'Kam patří tečka za rokem vydání?',
    'intro' => 'V katalogu i v exportu má citace vypadat stejně. Nechám-li závorky a tečku v šabloně, budu při první změně opravovat ještě export.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Jedna citace pro dva weby" hidden><button type="button" aria-controls="variant-vlastni-balicek-0" aria-pressed="true">Společný formát</button><button type="button" aria-controls="variant-vlastni-balicek-1" aria-pressed="false">Na webu</button></div><div id="variant-vlastni-balicek-0">',
        [
            'file' => 'CitationFormatter.php',
            'id' => 'variant-vlastni-balicek-0-code',
            'code' => $examples->load('examples/custom-package/CitationFormatter.php.txt'),
        ],
        '<p class="case-result">Výsledkem je obyčejný text <code>Město na Labi (2024).</code> Můžu ho zapsat rovnou do exportu.</p></div><div id="variant-vlastni-balicek-1">',
        [
            'file' => 'citation.php',
            'id' => 'variant-vlastni-balicek-1-code',
            'code' => $examples->load('examples/custom-package/citation.php.txt'),
        ],
        '<p class="case-result">Až při vykreslení do HTML ošetřím speciální znaky. Do textového exportu se tak nedostanou HTML entity.</p></div></div>',
    ],
    'topic' => 'documentation.packages',
    'links' => [
        [
            $urls->path('documentation.packages'),
            'Vlastní Composer balíčky v dokumentaci',
        ],
    ],
    'sections' => [
        'katalog-s-lokalnim-balickem' => [
            'title' => 'Katalog s lokálním balíčkem',
            'blocks' => [
                '<p><a href="' . e($assets->getDownload('cs', 'custom-package')) . '">Stáhnout ukázkový projekt (ZIP)</a></p><p>Archiv obsahuje aplikaci a samostatný balíček <code>demo/publications</code>. Po rozbalení v adresáři <code>katalog-publikaci</code> spusťte oba příkazy.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample0-2',
                    'code' => $examples->load('examples/custom-package/katalog-s-lokalnim-balickem.txt'),
                ],
                '<p>Na adrese <code>http://127.0.0.1:8000/</code> se má objevit „Město na Labi (2024).“ Úvodní routa a vstupní soubor jsou stejné jako v <a href="' . e($urls->path('getting-started')) . '">prvním projektu</a>.</p>',
            ],
        ],
        'co-patri-do-balicku' => [
            'title' => 'Co patří do balíčku',
            'blocks' => [
                '<p>Když přidám další web, zkopíruji snadno i tři řádky se sprintf(). Až ale budu měnit zápis roku nebo jména autora, musím dohledat každou kopii. Proto dávám formát citace do malé třídy se dvěma vstupy a jedním textovým výstupem. Composer načte třídy z adresáře <code>src/</code> podle pravidla PSR-4. Formátování citace tak lze použít i v jiné aplikaci nebo při exportu do textového souboru.</p>',
                [
                    'file' => 'packages/publications/composer.json',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/packages/composer.json.txt'),
                ],
                [
                    'file' => 'packages/publications/src/CitationFormatter.php',
                    'id' => 'sample1-2',
                    'code' => $examples->load('documentation/packages/CitationFormatter.php.txt'),
                ],
                '<p>Šablona dostane hotovou citaci. Speciální znaky v názvu knihy se ošetří až při výpisu do HTML.</p>',
                [
                    'file' => 'packages/publications/views/citation.php',
                    'id' => 'sample1-4',
                    'code' => $examples->load('examples/custom-package/citation.php-2.txt'),
                ],
            ],
        ],
        'registrace-sluzby-a-sablony' => [
            'title' => 'Registrace služby a šablony',
            'blocks' => [
                '<p>Při <code>register()</code> provider přidá službu do kontejneru. V metodě <code>boot()</code> už má k dispozici registr šablon. Pod jménem <code>publications</code> mu předá cestu k adresáři uvnitř balíčku.</p>',
                [
                    'file' => 'packages/publications/src/PublicationProvider.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/packages/PublicationProvider.php.txt'),
                ],
                '<p>Stejným způsobem se do příslušných registrů přidávají <a href="https://github.com/johnnyxlemonade/framework/blob/main/docs/database.md#explicit-directory-discovery">migrace</a> a <a href="https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md#translation-resources">překlady</a>.</p>',
            ],
        ],
        'co-patri-do-aplikace' => [
            'title' => 'Co patří do aplikace',
            'blocks' => [
                '<p>V kořenovém <code>composer.json</code> ukazuje repozitář typu <code>path</code> na místní adresář. Composer z něj při instalaci zkopíruje balíček do <code>vendor/</code>. Při úpravách zdrojových souborů můžete kopii obnovit příkazem <code>composer reinstall demo/publications</code>.</p>',
                [
                    'file' => 'composer.json',
                    'id' => 'sample3-1',
                    'code' => $examples->load('examples/custom-package/composer.json.txt'),
                ],
                '<p>V této aplikaci potřebujeme provider jen na webu. Pokud má službu používat také konzolový příkaz, přesuňte <code>Providers</code> z části <code>http</code> do <code>shared</code>.</p>',
                [
                    'file' => 'app/Config/Config.yaml',
                    'id' => 'sample3-3',
                    'code' => $examples->load('documentation/packages/Config.yaml.txt'),
                ],
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample3-4',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
            ],
        ],
        'vykresleni-citace' => [
            'title' => 'Vykreslení citace',
            'blocks' => [
                '<p>Controller zná šablonu pod názvem <code>publications::citation</code>. Cestu k souboru v balíčku vyhledá renderer podle jména zaregistrovaného v provideru.</p>',
                [
                    'file' => 'app/Controllers/HomeController.php',
                    'id' => 'sample4-1',
                    'code' => $examples->load('examples/custom-package/HomeController.php.txt'),
                ],
                '<p>Zkuste v controlleru změnit název knihy. Formát citace se upravuje odděleně v metodě <code>CitationFormatter::format()</code>.</p>',
            ],
        ],
    ],
];
