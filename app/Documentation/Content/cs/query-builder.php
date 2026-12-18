<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Query Builder',
    'intro' => 'Čtenář vybere vydavatele a já potřebuji na dvou místech stejnou podmínku. Nad výpisem píšu, kolik knih jsem našel. Pod ním stránkuji po dvaceti. Když se tyhle dva dotazy rozejdou, poslední stránka bývá prázdná.',
    'links' => [
        [
            $urls->path('examples.book-selection'),
            'Ukázka · Prázdný výběr',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Database/QueryBuilder.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'podminka-jen-pro-aktivni-filtr' => [
            'title' => 'Podmínka jen pro aktivní filtr',
            'blocks' => [
                '<p>V <code>$database</code> mám službu <code>Lemonade\\Framework\\Database\\Database</code>. Metoda <code>table()</code> mi vrátí nový <code>QueryBuilder</code>. Když na něm zavolám <code>where()</code>, dostanu kopii s přidanou podmínkou. Původní dotaz zůstane beze změny.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Podmínka v PHP</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Stejný filtr přes when()</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Podmínka v PHP',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/query-builder/podminka-jen-pro-aktivni-filtr.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Stejný filtr přes when()',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/query-builder/podminka-jen-pro-aktivni-filtr-2.txt'),
                ],
                '</div></div><p>V obou případech je <code>$publisherId</code> ověřené ID nebo <code>null</code>. Na samostatném řádku <code>$query-&gt;where(...)</code> se snadno přehlédne chybějící přiřazení. PHP si nestěžuje, jen se pak vypíšou knihy všech vydavatelů. U <code>when()</code> musí upravený dotaz vrátit i callback.</p>',
            ],
        ],
        'odkud-se-ctou-data' => [
            'title' => 'Odkud se čtou data',
            'blocks' => [
                '<p>Při práci s modelem mi stačí <code>$books-&gt;query()</code>. Pokud už mám samotný databázový ovladač, můžu začít přes <code>QueryBuilder::make($driver)-&gt;from("books")</code>. Metody <code>from()</code> a <code>table()</code> tu mají stejný význam. Pro složitější zdroj dat je k dispozici <code>fromRaw()</code> s parametry nebo <code>fromSubquery()</code>.</p>',
            ],
        ],
        'stejne-nazvy-na-vice-strankach' => [
            'title' => 'Stejné názvy na více stránkách',
            'blocks' => [
                '<p>Nejdřív si spočítám všechny odpovídající knihy. Výběr sloupců, řazení a omezení počtu řádků potřebuji až u samotného výpisu. Při shodě názvů rozhoduje <code>id</code>.</p>',
                [
                    'file' => 'Druhá stránka výpisu',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/query-builder/stejne-nazvy-na-vice-strankach.txt'),
                ],
                '<p>Pokud filtr najde 23 knih, na druhé stránce budou tři. Stejné omezení můžete předat rovnou metodě <code>getArray(20, 20)</code>. Samostatnou metodu <code>offset()</code> používejte až po <code>limit()</code>, která nastavuje obě hodnoty.</p>',
            ],
        ],
        'jaky-vysledek-potrebuji' => [
            'title' => 'Jaký výsledek potřebuji',
            'blocks' => [
                '<p>Na stránce s detailem obvykle využiji celý řádek. Pro rozbalovací seznam vydavatelů mi stačí dvojice ID a názvu.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Jeden řádek</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Jeden sloupec</button><button type="button" aria-controls="files-3-1-file-2" aria-pressed="false">Volby do formuláře</button><button type="button" aria-controls="files-3-1-file-3" aria-pressed="false">Export</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Jeden řádek',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Jeden sloupec',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji-2.txt'),
                ],
                '</div><div id="files-3-1-file-2">',
                [
                    'file' => 'Volby do formuláře',
                    'id' => 'files-3-1-code-2',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji-3.txt'),
                ],
                '</div><div id="files-3-1-file-3">',
                [
                    'file' => 'Export',
                    'id' => 'files-3-1-code-3',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji-4.txt'),
                ],
                '</div></div><p><code>pluck()</code> bez druhého argumentu vrátí seznam hodnot. Pro klíč volím unikátní sloupec, jinak další řádek přepíše předchozí. Na pouhou kontrolu existence stačí <code>exists()</code> nebo <code>doesntExist()</code>. Když potřebuji přímo výsledek ovladače, volám <code>get()</code>. Může vrátit i logickou hodnotu.</p>',
            ],
        ],
        'kdyz-je-vyber-prazdny' => [
            'title' => 'Když je výběr prázdný',
            'blocks' => [
                '<p>U filtru vydavatelů může prázdný seznam znamenat „všichni“. U exportu zaškrtnutých knih znamená „žádná“. Na tomhle rozdílu záleží, protože <code>whereIn()</code> s prázdným polem podmínku vynechá.</p>',
                [
                    'file' => 'Export vybraných knih',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/query-builder/kdyz-je-vyber-prazdny.txt'),
                ],
                '<p>Stejně se chová i <code>whereNotIn()</code>. O tom, co prázdný výběr znamená, proto rozhoduji ještě před sestavením dotazu.</p>',
            ],
        ],
        'hledani-v-katalogu' => [
            'title' => 'Hledání v katalogu',
            'blocks' => [
                '<p>Pokud čtenář začne psát název, můžu hledat jen na začátku. U volného hledání nechám <code>whereLike()</code> hledat i uvnitř názvu.</p>',
                [
                    'file' => 'Začátek názvu a rok vydání',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/query-builder/hledani-v-katalogu.txt'),
                ],
                '<dl class="field-types"><dt><code>whereLike()</code></dt><dd>Volba after přidá % za hledaný text, before před něj. Výchozí volba both hledá kdekoliv. Opačnou podmínku zapíšete přes whereNotLike().</dd><dt><code>where()</code></dt><dd>Operátor je součástí prvního argumentu, například „year &gt;=“. Více rovností můžete předat v jednom asociativním poli.</dd><dt><code>whereNull()</code></dt><dd>Test na NULL. Pro opačný případ slouží whereNotNull(), pro rozsah whereBetween() a whereNotBetween().</dd><dt><code>orWhere()</code></dt><dd>Připojí podmínku přes OR. Stejné varianty existují i pro LIKE, IN, NULL a BETWEEN.</dd></dl><p>Podmínku zveřejnění musí splnit i kniha, která odpovídá druhé části hledání. Proto dávám obě alternativy do závorek. Hodnoty předávám odděleně od SQL.</p>',
                [
                    'file' => 'Název nebo kód knihy',
                    'id' => 'sample5-4',
                    'code' => $examples->load('documentation/query-builder/hledani-v-katalogu-2.txt'),
                ],
                '<dl class="field-types"><dt><code>orWhereLike(), orWhereNotLike()</code></dt><dd>Další možnost vyhledání podle textu.</dd><dt><code>orWhereIn(), orWhereNotIn()</code></dt><dd>Výběr ze seznamu hodnot nebo jeho vyloučení.</dd><dt><code>orWhereNull(), orWhereNotNull()</code></dt><dd>Alternativa pro chybějící nebo vyplněnou hodnotu.</dd><dt><code>orWhereBetween(), orWhereNotBetween()</code></dt><dd>Hodnota uvnitř rozsahu nebo mimo něj.</dd><dt><code>orWhereInSubquery(), orWhereNotInSubquery()</code></dt><dd>Seznam hodnot poskytne druhý dotaz.</dd><dt><code>orWhereRaw()</code></dt><dd>Vlastní podmínka s parametry připojená přes OR.</dd></dl>',
            ],
        ],
        'spojovani-tabulek' => [
            'title' => 'Spojování tabulek',
            'blocks' => [
                '<p>V katalogu chci zobrazit i knihy, u kterých zatím neznám vydavatele. Proto volím <code>LEFT JOIN</code>. V první variantě srovnávám dva sloupce. Ve druhé chci navíc vypsat jméno jen u aktivního vydavatele.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-6-1-file-0" aria-pressed="true">Dva sloupce</button><button type="button" aria-controls="files-6-1-file-1" aria-pressed="false">Podmínka při spojení</button></div><div id="files-6-1-file-0">',
                [
                    'file' => 'Dva sloupce',
                    'id' => 'files-6-1-code-0',
                    'code' => $examples->load('documentation/query-builder/spojovani-tabulek.txt'),
                ],
                '</div><div id="files-6-1-file-1">',
                [
                    'file' => 'Podmínka při spojení',
                    'id' => 'files-6-1-code-1',
                    'code' => $examples->load('documentation/query-builder/spojovani-tabulek-2.txt'),
                ],
                '</div></div><p>Kdybych přesunul podmínku <code>p.active = 1</code> do <code>WHERE</code>, ztratily by se i knihy bez vydavatele. U <code>joinRaw()</code> patří hodnoty před typ spojení, u <code>join()</code> je pořadí opačné. Názvy sloupců v <code>select()</code> a <code>orderBy()</code> vybírám z předem určeného seznamu. Pro výraz nebo alias používám <code>selectRaw()</code>.</p>',
            ],
        ],
        'kolik-knih-vydavatel-vydal' => [
            'title' => 'Kolik knih vydavatel vydal',
            'blocks' => [
                '<p>V přehledu mají zůstat vydavatelé s alespoň pěti zveřejněnými tituly. Podmínka <code>where()</code> rozhoduje, které knihy započítám. Podmínka <code>havingRaw()</code> se vyhodnotí až nad celou skupinou.</p>',
                [
                    'file' => 'Počty podle vydavatele',
                    'id' => 'sample7-1',
                    'code' => $examples->load('documentation/query-builder/kolik-knih-vydavatel-vydal.txt'),
                ],
                '<p>Když už mám pro výsledek jméno a databáze ho dovoluje použít v <code>HAVING</code>, mohu použít i <code>having()</code>, <code>havingIn()</code> nebo <code>havingBetween()</code>. Pro vyloučení hodnot slouží <code>havingNotIn()</code> a <code>havingNotBetween()</code>. Pro prostý seznam různých vydavatelů vystačím s <code>select("publisher_id")-&gt;distinct()</code>.</p><p>Podmínky nad skupinou můžete kombinovat přes <code>orHaving()</code> a <code>orHavingRaw()</code>. Pro seznamy a rozsahy existují i varianty <code>orHavingIn()</code>, <code>orHavingNotIn()</code>, <code>orHavingBetween()</code> a <code>orHavingNotBetween()</code>.</p>',
            ],
        ],
        'poddotaz-misto-druhe-cesty-do-databaze' => [
            'title' => 'Poddotaz místo druhé cesty do databáze',
            'blocks' => [
                '<p>ID vydavatelů nemusím přenášet do PHP, abych je hned poslal zpátky. Připravený dotaz můžu připojit přímo k tabulce vydavatelů.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-8-1-file-0" aria-pressed="true">Vydavatelé s knihami</button><button type="button" aria-controls="files-8-1-file-1" aria-pressed="false">Včetně počtu knih</button></div><div id="files-8-1-file-0">',
                [
                    'file' => 'Vydavatelé s knihami',
                    'id' => 'files-8-1-code-0',
                    'code' => $examples->load('documentation/query-builder/poddotaz-misto-druhe-cesty-do-databaze.txt'),
                ],
                '</div><div id="files-8-1-file-1">',
                [
                    'file' => 'Včetně počtu knih',
                    'id' => 'files-8-1-code-1',
                    'code' => $examples->load('documentation/query-builder/poddotaz-misto-druhe-cesty-do-databaze-2.txt'),
                ],
                '</div></div><p>První varianta zahrne každého vydavatele s alespoň jednou knihou. Druhá používá předchozí dotaz s hranicí pěti titulů. Pro opačný výběr slouží <code>whereNotInSubquery()</code>. U něj si hlídám hlavně hodnoty <code>NULL</code> v poddotazu.</p><p><code>selectSubquery()</code> přidá výslednou hodnotu jako sloupec, <code>fromSubquery()</code> použije dotaz jako zdroj řádků. Pro složitější spojení jsou k dispozici <code>joinSubquery()</code>, <code>joinSubqueryRaw()</code> a <code>leftJoinSubquery()</code>. Když mají dva výpisy stejné sloupce, <code>union()</code> odstraní shodné řádky a <code>unionAll()</code> je ponechá.</p>',
            ],
        ],
        'zapis-a-zmeny-dat' => [
            'title' => 'Zápis a změny dat',
            'blocks' => [
                '<p>Při úpravě jedné knihy většinou používám <a href="' . e($urls->path('documentation.models')) . '">model</a>. Pokud píšu přímo přes builder, sám vybírám sloupce a rozhoduji i o tom, zda mám změnit datum poslední úpravy.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-9-1-file-0" aria-pressed="true">Vložení</button><button type="button" aria-controls="files-9-1-file-1" aria-pressed="false">Oprava</button><button type="button" aria-controls="files-9-1-file-2" aria-pressed="false">Počet stažení</button></div><div id="files-9-1-file-0">',
                [
                    'file' => 'Vložení',
                    'id' => 'files-9-1-code-0',
                    'code' => $examples->load('documentation/query-builder/zapis-a-zmeny-dat.txt'),
                ],
                '</div><div id="files-9-1-file-1">',
                [
                    'file' => 'Oprava',
                    'id' => 'files-9-1-code-1',
                    'code' => $examples->load('documentation/query-builder/zapis-a-zmeny-dat-2.txt'),
                ],
                '</div><div id="files-9-1-file-2">',
                [
                    'file' => 'Počet stažení',
                    'id' => 'files-9-1-code-2',
                    'code' => $examples->load('documentation/query-builder/zapis-a-zmeny-dat-3.txt'),
                ],
                '</div></div><p><code>update()</code> i <code>delete()</code> bez podmínky vrátí <code>false</code>. Přímé <code>delete()</code> maže řádky fyzicky, i když má model zapnutý koš. Číselný sloupec můžete změnit přes <code>increment()</code> nebo <code>decrement()</code> přímo v databázi.</p>',
            ],
        ],
        'vice-radku-jednim-dotazem' => [
            'title' => 'Více řádků jedním dotazem',
            'blocks' => [
                '<p>U nočního importu mám v databázi unikátní index na <code>source_id</code>. Při shodě chci tentokrát převzít jen název. Text, který doplnil redaktor, nechám být.</p>',
                [
                    'file' => 'MySQL a MariaDB',
                    'id' => 'sample10-1',
                    'code' => $examples->load('documentation/query-builder/vice-radku-jednim-dotazem.txt'),
                ],
                '<p>Na rozdílu mezi oběma metodami <code>upsert()</code> záleží. Builder dostane seznam řádků a názvy sloupců, které smí přepsat. <a href="' . e($urls->path('documentation.models')) . '#podle-ceho-knihu-poznam">Model</a> dostane jeden řádek a název sloupce, podle kterého ho hledá.</p><p>Pro vložení celé dávky slouží <code>batchInsert()</code>, pro změnu existujících řádků <code>batchUpdate($rows, "source_id")</code>. U vkládání zachovejte stejné klíče ve stejném pořadí. <code>insertOrIgnore()</code> sestavuje <code>INSERT IGNORE</code> a <code>upsert()</code> používá <code>ON DUPLICATE KEY UPDATE</code>. Oba zápisy jsou specifické pro MySQL a MariaDB.</p>',
            ],
        ],
        'zamykani-radku' => [
            'title' => 'Zamykání řádků',
            'blocks' => [
                '<p>Pokud se podle přečteného stavu rozhoduji o další změně, držím čtení i zápis v jedné <a href="' . e($urls->path('documentation.transactions')) . '">transakci</a> na stejném spojení. Pro přípravu změny slouží <code>lockForUpdate()</code>, pro sdílený zámek <code>sharedLock()</code>. Do SQL se přidá <code>FOR UPDATE</code> nebo <code>LOCK IN SHARE MODE</code>. Před použitím ověřte podporu v cílové databázi.</p>',
            ],
        ],
    ],
];
