<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Modely a ukládání dat',
    'intro' => 'V pondělí se z katalogu načte kniha s překlepem v názvu. V úterý ho redaktor opraví. Co se stane ve středu, až import spustím znovu?',
    'links' => [
        [
            $urls->path('examples.book-import'),
            'Ukázka · Noční import',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Database/Model.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'povolena-pole' => [
            'title' => 'Povolená pole',
            'blocks' => [
                '<p>U knihy rozlišuji dva identifikátory. Pod <code>id</code> ji zná moje aplikace. Pod <code>source_id</code> ji dostávám z cizího katalogu. Obojí se hodí, ale každé při jiné operaci.</p>',
                [
                    'file' => 'app/Models/Book.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/models/Book.php.txt'),
                ],
                '<p>V příkladech je <code>$books</code> instance <code>Book</code>. Přes konstruktor model dostává <code>DatabaseDriverInterface</code>. Nechávám ho proto sestavit kontejnerem. Jedna instance mi dovolí pracovat s celou tabulkou. Nalezenou knihu dostanu jako pole.</p><p>Prázdné <code>allowedFields</code> propustí všechny položky. Do importu proto z cizích dat vybírám jen kód a název. Skutečnost, že model umí změnit i příznak zveřejnění, ještě neznamená, že ho má přebírat z katalogu.</p>',
            ],
        ],
        'cteni-z-modelu' => [
            'title' => 'Čtení z modelu',
            'blocks' => [
                '<p>Když redaktor otevře detail, znám naše ID. Při importu znám jen kód z katalogu. V obou případech dostanu jeden řádek, případně <code>null</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Detail</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Výběr knih</button><button type="button" aria-controls="files-1-1-file-2" aria-pressed="false">Počty</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Detail',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/models/cteni-z-modelu.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Výběr knih',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/models/cteni-z-modelu-2.txt'),
                ],
                '</div><div id="files-1-1-file-2">',
                [
                    'file' => 'Počty',
                    'id' => 'files-1-1-code-2',
                    'code' => $examples->load('documentation/models/cteni-z-modelu-3.txt'),
                ],
                '</div></div><p><code>all()</code> načte všechny dostupné řádky. <code>findMany([])</code> vrátí prázdné pole. Důležitý rozdíl poznáte u <code>where()</code>. Na modelu už dostanete řádky. Pokud chcete pokračovat řazením nebo spojením tabulek, začněte přes <code>query()</code> nebo <code>builder()</code>.</p>',
                [
                    'file' => 'Knihy seřazené podle názvu',
                    'id' => 'sample1-3',
                    'code' => $examples->load('documentation/models/cteni-z-modelu-4.txt'),
                ],
            ],
        ],
        'prvni-a-opakovany-import' => [
            'title' => 'První a opakovaný import',
            'blocks' => [
                '<p>Sloupec <code>source_id</code> má v databázi unikátní index. V pondělních datech je navíc jedno „b“. Při prvním importu se název uloží přesně tak, jak přišel.</p>',
                [
                    'file' => 'Pondělní import',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/models/prvni-a-opakovany-import.txt'),
                ],
                '<p>Do prvního argumentu patří jen to, podle čeho knihu bezpečně poznám. Pokud bych do něj přidal i název, po úterní opravě by už hledání neodpovídalo stejnému řádku.</p>',
            ],
        ],
        'kdo-rozhoduje-o-nazvu' => [
            'title' => 'Kdo rozhoduje o názvu',
            'blocks' => [
                '<p>Ve středu dostanu stejný soubor. Tady se rozhoduji, jestli má poslední slovo redaktor, nebo dodavatel dat.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Rozhoduje redakce</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Rozhoduje katalog</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Rozhoduje redakce',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/models/kdo-rozhoduje-o-nazvu.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Rozhoduje katalog',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/models/kdo-rozhoduje-o-nazvu-2.txt'),
                ],
                '</div></div><p><code>firstOrCreate()</code> u nalezené knihy druhý argument nepoužije. <code>updateOrCreate()</code> ji podle něj upraví a znovu načte. Obě metody vracejí pole. Pokud se vložení nezdaří a metoda nevyhodí výjimku, může být prázdné. Vyhledání a vložení jsou dva dotazy, takže při souběhu se pořád spoléhám na unikátní index.</p>',
            ],
        ],
        'podle-ceho-knihu-poznam' => [
            'title' => 'Podle čeho knihu poznám',
            'blocks' => [
                '<p>U editačního formuláře už většinou vím, zda knihu zakládám, nebo upravuji. Při přímém volání <code>insert()</code> a <code>update()</code> je to vidět i z návratové hodnoty.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">Nová kniha</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Editace</button><button type="button" aria-controls="files-4-1-file-2" aria-pressed="false">Společný formulář</button><button type="button" aria-controls="files-4-1-file-3" aria-pressed="false">Klíč dodavatele</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'Nová kniha',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Editace',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam-2.txt'),
                ],
                '</div><div id="files-4-1-file-2">',
                [
                    'file' => 'Společný formulář',
                    'id' => 'files-4-1-code-2',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam-3.txt'),
                ],
                '</div><div id="files-4-1-file-3">',
                [
                    'file' => 'Klíč dodavatele',
                    'id' => 'files-4-1-code-3',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam-4.txt'),
                ],
                '</div></div><p>Bez primárního klíče, s <code>null</code> nebo s prázdným řetězcem zavolá <code>save()</code> metodu <code>insert()</code>. Jinak předá ID metodě <code>update()</code>. Předem nezjišťuje, jestli daný řádek existuje. Úspěšný <code>update()</code> může znamenat i nula změněných řádků.</p><p><code>insert()</code> vrátí ID nebo <code>null</code>. Když ovladač potvrdí vložení, ale neumí předat ID, dostanete <code>0</code>. Proto výsledek porovnávám s <code>null</code>.</p><p><code>upsert()</code> s primárním klíčem používá <code>save()</code>. S jiným klíčem nejdřív zjišťuje existenci záznamu, a to i mezi smazanými. Knihu z koše tím automaticky neobnovíte. Pro zápis celé dávky v jednom SQL příkazu má <a href="' . e($urls->path('documentation.query-builder')) . '#vice-radku-jednim-dotazem">Query Builder vlastní upsert()</a>.</p>',
            ],
        ],
        'kdo-a-kdy-knihu-upravil' => [
            'title' => 'Kdo a kdy knihu upravil',
            'blocks' => [
                '<p>Datum poslední úpravy nemusím posílat z každého formuláře. V modelu zapnu sledování času a před uložením předám ID přihlášeného redaktora.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-5-1-file-0" aria-pressed="true">V modelu Book</button><button type="button" aria-controls="files-5-1-file-1" aria-pressed="false">Při uložení</button></div><div id="files-5-1-file-0">',
                [
                    'file' => 'V modelu Book',
                    'id' => 'files-5-1-code-0',
                    'code' => $examples->load('documentation/models/kdo-a-kdy-knihu-upravil.txt'),
                ],
                '</div><div id="files-5-1-file-1">',
                [
                    'file' => 'Při uložení',
                    'id' => 'files-5-1-code-1',
                    'code' => $examples->load('documentation/models/kdo-a-kdy-knihu-upravil-2.txt'),
                ],
                '</div></div><p>Při vložení model doplní <code>created_at</code> a <code>updated_at</code>, při změně už jen <code>updated_at</code>. Se známým uživatelem obdobně vyplní <code>created_by</code> a <code>updated_by</code>. Názvy sloupců lze změnit přes <code>createdAt</code>, <code>updatedAt</code>, <code>createdBy</code> a <code>updatedBy</code>. Sloupce musí v tabulce existovat.</p><p>Tyto sloupce model při zapnutém sledování povolí i mimo <code>allowedFields</code>. Předané hodnoty mohou mít přednost, proto je ze vstupu formuláře nepřebírám. ID uživatele zůstává na instanci, dokud ho nezměním. Po skončení importu ho proto nastavím zpátky na <code>null</code>.</p>',
            ],
        ],
        'kos-a-obnova' => [
            'title' => 'Koš a obnova',
            'blocks' => [
                '<p>Pro koš přidám do tabulky sloupec <code>deleted_at</code>, který může být <code>NULL</code>, a v modelu nastavím <code>protected bool $useSoftDeletes = true;</code>. Případný jiný název sloupce patří do <code>$deletedAt</code>.</p>',
                [
                    'file' => 'Co uvidí redaktor',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/models/kos-a-obnova.txt'),
                ],
                '<p><code>withDeleted()</code> a <code>onlyDeleted()</code> se spotřebují při vytvoření příštího builderu. Další běžný výpis už smazané knihy opět skryje. <code>deleteWhere()</code> a <code>restoreWhere()</code> pracují s podmínkou a prázdnou podmínku odmítnou. Bez zapnutého koše maže <code>delete()</code> fyzicky. <code>forceDelete()</code> smaže řádek natrvalo i se zapnutým košem.</p>',
            ],
        ],
        'spolecne-podminky-vypisu' => [
            'title' => 'Společné podmínky výpisu',
            'blocks' => [
                '<p>Výběr zveřejněných knih potřebuji v katalogu i při tvorbě mapy webu. Pokud do něj později přidám datum vydání, chci upravit jedno místo. Takové pojmenované podmínce se v modelu říká scope.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-7-1-file-0" aria-pressed="true">Metoda v Book</button><button type="button" aria-controls="files-7-1-file-1" aria-pressed="false">Nový dotaz</button><button type="button" aria-controls="files-7-1-file-2" aria-pressed="false">Rozepsaný dotaz</button></div><div id="files-7-1-file-0">',
                [
                    'file' => 'Metoda v Book',
                    'id' => 'files-7-1-code-0',
                    'code' => $examples->load('documentation/models/spolecne-podminky-vypisu.txt'),
                ],
                '</div><div id="files-7-1-file-1">',
                [
                    'file' => 'Nový dotaz',
                    'id' => 'files-7-1-code-1',
                    'code' => $examples->load('documentation/models/spolecne-podminky-vypisu-2.txt'),
                ],
                '</div><div id="files-7-1-file-2">',
                [
                    'file' => 'Rozepsaný dotaz',
                    'id' => 'files-7-1-code-2',
                    'code' => $examples->load('documentation/models/spolecne-podminky-vypisu-3.txt'),
                ],
                '</div></div><p><code>scoped()</code> začíná s novým dotazem, <code>applyScope()</code> převezme ten, který mu předám. V obou případech vracím z metody upravený <a href="' . e($urls->path('documentation.query-builder')) . '">Query Builder</a>. Název <code>by_publisher</code> by odpovídal metodě <code>scopeByPublisher()</code>. Další argumenty se předávají za builderem.</p>',
            ],
        ],
        'pred-zapisem-a-po-nem' => [
            'title' => 'Před zápisem a po něm',
            'blocks' => [
                '<p>Mezery na kraji názvu chci odstranit při každé běžné editaci. V modelu proto přiřadím stejnou metodu k vložení i změně.</p>',
                [
                    'file' => 'Uvnitř třídy Book',
                    'id' => 'sample8-1',
                    'code' => $examples->load('documentation/models/pred-zapisem-a-po-nem.txt'),
                ],
                '<p>Metoda dostává pole s kontextem operace a vrací ho celé. U zápisu jsou připravené hodnoty pod klíčem <code>data</code>. Po vložení jsou v <code>afterInsert</code> i <code>id</code> a <code>result</code>. Při změně lze použít <code>afterUpdate</code>. O dokončení celé <a href="' . e($urls->path('documentation.transactions')) . '">transakce</a> se tím ale nic nedozvím.</p><p>Pro čtení slouží <code>beforeFind</code> a <code>afterFind</code>, pro mazání <code>beforeDelete</code> a <code>afterDelete</code>. Při <code>first()</code> proběhne uvnitř i <code>where()</code>, takže v obsluze čtení rozlišuji hodnotu <code>operation</code>. Přímý zápis přes builder tyto metody modelu nevolá. Nastavení <code>allowCallbacks</code> dovoluje jejich volání vypnout.</p>',
            ],
        ],
        'zapis-po-davkach' => [
            'title' => 'Zápis po dávkách',
            'blocks' => [
                '<p>Když přijde soubor s opravami, klíčem bývá kód dodavatele. Po filtrování přes <code>allowedFields</code> musí v každém řádku zůstat i sloupec, podle kterého se změny přiřadí.</p>',
                [
                    'file' => 'Opravy z katalogu',
                    'id' => 'sample9-1',
                    'code' => $examples->load('documentation/models/zapis-po-davkach.txt'),
                ],
                '<p><code>insertBatch()</code> vloží nové řádky. <code>updateBatch()</code> mění existující podle zvoleného sloupce, standardně podle primárního klíče. Pro obě operace slouží samostatné metody <code>beforeInsertBatch</code>, <code>afterInsertBatch</code>, <code>beforeUpdateBatch</code> a <code>afterUpdateBatch</code>. V poli <code>data</code> dostanou celou dávku.</p><p><code>batchUpsert()</code> prochází řádky a pro každý zvlášť volá <code>upsert()</code>. Pokud potřebuji při jediné chybě vrátit celý import zpět, provedu zápisy v transakci a při neúspěchu vyhodím výjimku.</p>',
            ],
        ],
        'velky-export-a-pocitadla' => [
            'title' => 'Velký export a počítadla',
            'blocks' => [
                '<p>Pro průběžný zápis do souboru mi stačí jeden řádek po druhém. Při předávání dat další službě se naopak může hodit celá dávka.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-10-1-file-0" aria-pressed="true">Po řádcích</button><button type="button" aria-controls="files-10-1-file-1" aria-pressed="false">Po dávkách</button></div><div id="files-10-1-file-0">',
                [
                    'file' => 'Po řádcích',
                    'id' => 'files-10-1-code-0',
                    'code' => $examples->load('documentation/models/velky-export-a-pocitadla.txt'),
                ],
                '</div><div id="files-10-1-file-1">',
                [
                    'file' => 'Po dávkách',
                    'id' => 'files-10-1-code-1',
                    'code' => $examples->load('documentation/models/velky-export-a-pocitadla-2.txt'),
                ],
                '</div></div><p><code>chunk()</code> čísluje stránky od jedné a zastaví se, když callback vrátí <code>false</code>. Používá posun přes <code>OFFSET</code>. Pokud by během exportu z výběru mizely řádky, další dávka může některé přeskočit. Pro pevné pořadí proto volím <code>query()-&gt;orderBy("id")-&gt;cursor()</code>.</p><p>Potřebuji-li jen zvýšit počet stažení, stačí <code>$books-&gt;increment($id, "downloads")</code>. Opačnou operaci dělá <code>decrement()</code>. Změnu počítadla provede databáze přímo. Zapnuté sledování času nebo uživatele může přidat ještě druhý zápis.</p>',
            ],
        ],
    ],
];
