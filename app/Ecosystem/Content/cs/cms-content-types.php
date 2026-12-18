<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Content Types',
    'intro' => 'Když do katalogu přidám pole „Vydavatel“, chci ho mít ve formuláři u knihy a ve výpisu podle něj filtrovat. Obojí si nastavím v administraci. Na výběr mám 15 typů polí včetně relací a opakovatelných skupin. Zvlášť určím, kdo smí knihy upravovat a kdo je může zveřejnit.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-cms-content-types',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'katalog-publikaci' => [
            'title' => 'Katalog publikací',
            'blocks' => [
                '<p>Zkuste si to v <a href="' . e($urls->path('architecture')) . '#modul">ukázkovém katalogu</a>. Přidejte pole „Vydavatel“, vyberte u jedné z knih vydavatele a knihu uložte. Pak si podle něj výpis vyfiltrujte.</p><p>U knihy si vedle vydavatele poznamenám ISBN a rok vydání, nahraju obálku a doplním autory. Co ale s knihou, na které se podílelo pět autorů a tři z nich už v katalogu mám?</p><p>V administraci si proto založím dva typy obsahu „Publikace“ a „Autoři“. U knihy vyberu autory v pořadí, v jakém jsou na obálce. Když pak jednomu z nich upravím medailonek, změna se projeví u všech jeho knih. Kapitoly patří ke konkrétní knize, takže na ně použiju <a href="#opakovatelne-skupiny">opakovatelnou skupinu</a>.</p><p>Jakmile typ aktivuju, objeví se v nabídce Obsah. Má vlastní výpis a formulář pro zadávání záznamů. Pořadí v menu nastavím u každého typu zvlášť. Na veřejném webu už si v aplikaci vyberu, která data načtu a jakou šablonou je zobrazím.</p>',
            ],
        ],
        'editor-poli' => [
            'title' => 'Editor polí',
            'blocks' => [
                '<p>Kvůli roku vydání mi přijde škoda zabrat celý řádek. Přetáhnu ho proto vedle ISBN. Řádek má dvanáct dílů, takže osm nechám pro ISBN a čtyři pro rok. Na další řádek dám přes celou šířku anotaci.</p><p>Když se formulář rozroste, rozdělím ho do záložek „Bibliografické údaje“, „Ukázka“ a „Ke stažení“. Mezi záložkami můžu přesouvat celé řádky. Uložené hodnoty přitom zůstanou na svém místě a v šabloně webu nic měnit nemusím.</p><p>U každého pole můžu upravit popisek, doplnit nápovědu, CSS třídy i vlastní HTML ID. Technický klíč zůstává po prvním uložení stejný. Když tedy přejmenuju „Rok“ na „Rok vydání“, v PHP se k hodnotě dál dostanu přes <code>year</code>.</p>',
            ],
        ],
        'typy-poli' => [
            'title' => 'Typy polí',
            'blocks' => [
                '<p>Rok vydání a počet stran ukládám jako celá čísla. V šabloně je od sebe rozeznám podle klíčů <code>year</code> a <code>page_count</code>. V editoru přitom pro obě pole vyberu stejný typ <code>integer</code>.</p><dl class="field-types"><dt><code>text</code></dt><dd>Jednořádkový text. Používám ho i pro ISBN, abych zachoval pomlčky a případné nuly na začátku.</dd><dt><code>textarea</code></dt><dd>Více řádků prostého textu, třeba pro krátkou anotaci.</dd><dt><code>richtext</code></dt><dd>Formátovaný text. Do délky textu se nezapočítávají HTML značky.</dd><dt><code>integer</code></dt><dd>Celé číslo pro rok vydání nebo počet stran.</dd><dt><code>decimal</code></dt><dd>Desetinné číslo. U ceny si můžu nastavit dvě desetinná místa.</dd><dt><code>boolean</code></dt><dd>Přepínač ano/ne, třeba u údaje „Rozebráno“.</dd><dt><code>date</code></dt><dd>Samotné datum, například den vydání knihy.</dd><dt><code>datetime</code></dt><dd>Datum i čas. U autorského čtení mě zajímá i to, v kolik začíná.</dd><dt><code>select</code></dt><dd>Výběr z předem seřazených možností, třeba „Pevná vazba“ a „Měkká vazba“.</dd><dt><code>image</code></dt><dd>Jeden obrázek, v katalogu třeba obálka.</dd><dt><code>gallery</code></dt><dd>Galerie naskenovaných stran. Pořadí obrázků může redaktor změnit.</dd><dt><code>file</code></dt><dd>Jeden soubor ke stažení, třeba ukázková kapitola v PDF.</dd><dt><code>files</code></dt><dd>Více souborů v jednom poli, například mapové přílohy.</dd><dt><code>relation</code></dt><dd>Vazba na jeden nebo víc záznamů jiného typu. Tak u knihy vybírám autory.</dd><dt><code>repeater</code></dt><dd>Skupina polí, kterou redaktor vyplní pro každou kapitolu zvlášť.</dd></dl>',
            ],
        ],
        'kontrola-hodnot-a-preklady' => [
            'title' => 'Kontrola hodnot a překlady',
            'blocks' => [
                '<p>Redaktor má obálku i anotaci, ale na přidělení ISBN ještě čeká. Knihu si může uložit jako koncept, i když jsem ISBN označil jako povinné pro zveřejnění. U textů můžu omezit délku, u čísel a dat nastavit dolní i horní mez. U výběru zadám jednotlivé možnosti, seřadím je a jednu z nich můžu nastavit jako výchozí.</p><p>U anotace zaškrtnu „Překládat hodnotu“. Redaktor tak může ke stejnému vydání knihy napsat českou i anglickou anotaci. Rok vydání zadá jen jednou. Pokud už v poli mám uložená data, musím při změně tohohle nastavení data převést migrací.</p><p>Jedinečnost můžu vyžadovat u polí <code>text</code>, <code>integer</code>, <code>decimal</code>, <code>date</code>, <code>datetime</code> a <code>select</code>. U překládaných hodnot se duplicity kontrolují v každém jazyce zvlášť. ISBN mám společné pro všechny překlady, takže se kontroluje napříč celým katalogem publikací.</p><p>Když mi administrace hlásí, že ISBN už v katalogu je, podívám se i do konceptů a do koše. Vyplněné ISBN tam zůstává rezervované. Při zapnutí kontroly jedinečnosti se nejdřív prověří stávající záznamy. Výchozí hodnotu takového pole musím nechat prázdnou.</p>',
            ],
        ],
        'relace-mezi-zaznamy' => [
            'title' => 'Relace mezi záznamy',
            'blocks' => [
                '<p>U vydavatele mi v tomhle katalogu stačí jedna vazba. U autorů povolím výběr více záznamů a jejich pořadí si upravím u každé knihy. Všechny překlady knihy sdílejí stejné vazby. Koho redaktor uvidí v nabídce, záleží na cílovém typu a jeho oprávněních.</p><p>Dokud v poli nějaké vazby mám, nemůžu změnit cílový typ. Kdybych chtěl dodatečně povolit jen jednoho autora, musel bych nejdřív projít knihy s více autory. U každé smí zbýt nejvýš jedna vazba.</p><p>Na stránce knihy potřebuju vypsat její autory. Na stránce autora mě zase zajímá, které knihy napsal. Pro první směr použiju <code>related()</code>, pro druhý <code>referencing()</code>. V ukázce má typ Publikace klíč <code>publication</code> a pole s autory klíč <code>authors</code>. Knihy autora načítám po dvanácti.</p>',
                [
                    'file' => 'Vazby v obou směrech',
                    'id' => 'sample4-3',
                    'code' => $examples->load('ecosystem/cms-content-types/relace-mezi-zaznamy.txt'),
                ],
                '<p>Ve výpisu si přes <code>relatedForRecords()</code> načtu autory pro všechny knihy na stránce najednou. Pokud mi stačí jejich ID, použiju <code>relatedIdsForRecords()</code>.</p>',
            ],
        ],
        'opakovatelne-skupiny' => [
            'title' => 'Opakovatelné skupiny',
            'blocks' => [
                '<p>Do obsahu knihy chci u každé kapitoly vypsat název, stručný popis a rozsah stran. V editoru si připravím tahle tři pole a redaktor pak přidá tolik položek, kolik má kniha kapitol. Položky může odebírat a přetažením měnit jejich pořadí.</p><p>Do jedné položky můžu dát 1 až 20 polí typu <code>text</code>, <code>textarea</code> nebo <code>richtext</code>. Kniha o třiceti kapitolách se tedy do ukázky vejde bez problémů. Každá položka má pořád jen tři pole. U každého zvlášť nastavím, jestli je povinné a jestli se překládá. Název kapitoly překládám, rozsah stran nechávám společný.</p><p>Skupině jsem dal klíč <code>chapters</code>, takže v PHP získám kapitoly přes <code>$record-&gt;getRepeatedField(\'chapters\')</code>. Když později pole s popisem kapitoly archivuju, už vyplněné popisy zůstanou uložené.</p>',
            ],
        ],
        'media-stitky-a-seo' => [
            'title' => 'Média, štítky a SEO',
            'blocks' => [
                '<p>U publikací zapnu hlavní obrázek pro obálku a galerii pro naskenované stránky. Ukázkovou kapitolu v PDF chci mít v šabloně vždycky po ruce, proto jí dám vlastní pole <code>sample</code>. Další soubory může redaktor přidat do příloh. U každého typu zvlášť můžu zapnout i štítky pro jednotlivé jazyky.</p><p>Veřejné adresy, SEO a nastavení zobrazení zapínám nezávisle na sobě. Titulek záznamu může mít až 255 znaků. Pro vyhledávače může redaktor zadat vlastní titulek o délce až 180 znaků, popis a klíčová slova.</p><p>Redaktor může knihu doporučit a vybrat, jestli má být vidět autor, datum vydání, hlavní obrázek, štítky, doba čtení nebo tlačítka pro sdílení. Jak se tahle nastavení na webu projeví, určuje šablona.</p>',
            ],
        ],
        'verejne-adresy' => [
            'title' => 'Veřejné adresy',
            'blocks' => [
                '<p>Pro knihu Dějiny Děčína chci adresu <code>/publikace/dejiny-decina</code>. V nastavení typu proto pro češtinu zadám jako základ cesty <code>publikace</code> a pro angličtinu <code>publications</code>. Pokud knihu potřebuju jen ve výpisu, můžu ji zveřejnit i bez vlastní adresy.</p><p>U vícesvazkové edice si můžu základ cesty vzít z jednoduché relace na edici. Když má edice Sever adresu <code>/edice/sever</code>, druhý díl může dostat adresu <code>/edice/sever/dil-2</code>.</p><p>Co když má edice zatím jen českou adresu a já přidávám anglický překlad druhého dílu? Nejdřív potřebuju aktivní kanonickou adresu edice v angličtině. Česká se místo ní nepoužije. Editor taky hlídá, aby se cesta ke svazku neodvozovala od edice, jejíž vlastní adresa zase závisí na svazku.</p><p>Když změním základ cesty, projeví se to až u nových adres. Odkazy na dřív vydané knihy zůstanou stejné. Pokud veřejné URL vypnu, další adresy nepřidám a stávající nemůžu ručně upravovat. Už rezervované adresy zůstanou obsazené.</p>',
            ],
        ],
        'opravneni-a-historie' => [
            'title' => 'Oprávnění a historie',
            'blocks' => [
                '<p>Redaktor, který do katalogu přidává knihy, kvůli tomu nemusí mít přístup k nastavení formuláře. U publikací mu můžu povolit zakládání a úpravy vlastních záznamů. U autorů mu stačí vybírat z těch, které už v katalogu máme. Na vlastní záznamy můžu omezit i zobrazení, vydání, smazání a obnovení.</p><p>Ve výpisu si můžu nechat třeba jen české koncepty knih od jednoho vydavatele. Filtry pracují s jazykem, stavem vydání, hodnotami polí i vazbami. Na změnu vlastníka záznamu je potřeba samostatné oprávnění.</p><p>V historii poznám, jestli někdo upravil překlad, záznam vydal, vrátil do konceptu nebo změnil vlastníka. Když obnovím knihu z koše, vrátí se jako koncept. Pokud obnovím celý smazaný typ obsahu, musím ho ještě znovu aktivovat.</p>',
            ],
        ],
        'vypis-a-vyhledavani' => [
            'title' => 'Výpis a vyhledávání',
            'blocks' => [
                '<p>Na webu si přes <code>PublishedRecordReadModel</code> načtu zveřejněné publikace v jazyce, který mi vrátí <code>PublicLocaleResolution</code>. V ukázce hledám v názvu knihy, anotaci i jménech autorů. Zajímají mě jen knihy vydané v letech 2020 až 2025. Přes <code>collection()</code> si nechám vrátit prvních dvanáct výsledků od nejnovějšího roku vydání.</p>',
                [
                    'file' => 'Hledání v katalogu',
                    'id' => 'sample9-1',
                    'code' => $examples->load('ecosystem/cms-content-types/vypis-a-vyhledavani.txt'),
                ],
                '<p>Přes <code>filters</code> porovnávám hodnoty polí, přes <code>relations</code> si můžu vybrat třeba knihy konkrétního autora podle jeho ID. Když chci najít knihy, u kterých zatím nikdo nevybral autora, použiju <code>relationPresence</code>. Výběr můžu omezit i podle štítku nebo předat seznam <code>recordIds</code>. Prázdný seznam vrátí prázdný výsledek.</p><p>Pokud potřebuju jen ID, stačí mi <code>selectIds()</code>. Když ve výsledcích hledání kombinuju knihy a autory, předám jejich typy a ID metodě <code>recordsForTypes()</code>.</p>',
            ],
        ],
        'nahled-a-detail' => [
            'title' => 'Náhled a detail',
            'blocks' => [
                '<p>Na textové výsledky hledání mi stačí <code>summaries()</code>. Načte vybrané hodnoty včetně opakovatelných skupin a vynechá média i štítky. Na úvodní stránce ale chci ukázat tři knihy s obálkou. U každé si proto vyžádám rok vydání, anotaci a náhledový obrázek.</p>',
                [
                    'file' => 'Tři publikace s obálkou',
                    'id' => 'sample10-1',
                    'code' => $examples->load('ecosystem/cms-content-types/nahled-a-detail.txt'),
                ],
                '<p>Stejný výběr polí můžu předat i metodám <code>collection()</code> a <code>others()</code>. Teprve když čtenář otevře knihu, načtu přes <code>record()</code> celý záznam včetně galerie, příloh a štítků. Pokud záznam není veřejně dostupný, dostanu <code>null</code>.</p><p>Do přepínače jazyků si vezmu adresy zveřejněných překladů z <code>languageAlternatives()</code>. Pro mapu webu potřebuju kromě adres i časy posledních změn. Obojí vrací <code>sitemapEntries()</code>.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-content-types/instalace.txt'),
                ],
                '<p>CMS Content Types vyžaduje Lemonade Framework <code>^2.0</code>, <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> <code>^2.0</code> a <a href="' . e($urls->path('ecosystem.cms-core')) . '">CMS Core</a> <code>^2.0</code>. Po instalaci spusťte migrace, synchronizujte oprávnění a publikujte soubory administrace.</p><p>Editor definic otevřete na adrese <code>&lt;admin-base&gt;/cms/content-types</code>. Potřebujete k tomu oprávnění <code>cms.content-types.view</code> a <code>cms.content-types.manage_definitions</code>. Práva pro práci se záznamy přidělte u každého typu zvlášť.</p><p>V rámci jednoho požadavku sdílejí administrace a veřejný web už načtené definice. Jestli používáte souborovou cache a aplikace běží na několika serverech, musí všechny zapisovat do stejného úložiště. Po uložení změn v editoru se katalog definic zneplatní. Při dalším čtení se ověří revize definic.</p>',
            ],
        ],
    ],
];
