<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Content Types',
    'intro' => 'V administraci si navrhnete vlastní formulář a určíte, kdo může záznamy upravovat a vydávat. Editor nabízí 15 typů polí včetně relací a opakovatelných skupin.',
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
                '<p><a href="' . e($urls->path('architecture')) . '#modul">V interaktivní ukázce</a> si můžete přidat vlastní pole a rovnou s ním pracovat v editoru i ve výpisu.</p><p>Kniha má ISBN, rok vydání, obálku a několik autorů. Jeden autor může napsat více knih. V administraci proto založíte typy „Publikace“ a „Autoři“. U knihy pak vyberete autory v pořadí, v jakém jsou uvedení na obálce.</p><p>Autorův medailonek stačí upravit jednou. Aktuální text se pak zobrazí u všech knih, které na autora odkazují. Kapitoly naopak patří ke konkrétní knize. Pro ně se hodí <a href="#opakovatelne-skupiny">opakovatelná skupina</a>.</p><p>Každý aktivní typ má v nabídce Obsah vlastní položku, výpis a formulář. Pořadí položek určuje správce v nastavení typu. Pro veřejný web vybírá data a šablonu aplikace.</p>',
            ],
        ],
        'editor-poli' => [
            'title' => 'Editor polí',
            'blocks' => [
                '<p>Formulář se skládá po řádcích. Pole přesunete přetažením a šířku nastavíte ve dvanáctinách řádku. ISBN může zabrat osm dílů, rok vydání zbývající čtyři. Anotace se pak roztáhne přes celý další řádek.</p><p>Delší formulář můžete rozdělit do záložek, třeba „Bibliografické údaje“, „Ukázka“ a „Ke stažení“. Mezi záložkami lze přesouvat celé řádky. Rozložení editoru nemění uložené hodnoty ani způsob, jakým k nim přistupuje web.</p><p>U pole lze změnit popisek, doplnit nápovědu, CSS třídy nebo vlastní HTML ID. Technický klíč po prvním uložení zůstává stejný. I když redaktor místo „Rok“ uvidí „Rok vydání“, šablona dál používá <code>year</code>.</p>',
            ],
        ],
        'typy-poli' => [
            'title' => 'Typy polí',
            'blocks' => [
                '<p>Technické názvy v přehledu označují druh pole. Konkrétnímu poli v editoru přidělíte vlastní klíč. Například <code>year</code> a <code>page_count</code> jsou dvě různá pole typu <code>integer</code>.</p><dl class="field-types"><dt><code>text</code></dt><dd>Jednořádkový text. U ISBN zachová úvodní nuly i pomlčky.</dd><dt><code>textarea</code></dt><dd>Víceřádkový text pro anotaci bez formátování.</dd><dt><code>richtext</code></dt><dd>Formátovaný text. Při kontrole délky se nepočítají HTML značky.</dd><dt><code>integer</code></dt><dd>Celé číslo pro rok vydání nebo počet stran.</dd><dt><code>decimal</code></dt><dd>Desetinné číslo. U ceny lze nastavit dvě desetinná místa.</dd><dt><code>boolean</code></dt><dd>Přepínač ano/ne pro údaj „Rozebráno“.</dd><dt><code>date</code></dt><dd>Kalendářní datum bez času, třeba den vydání.</dd><dt><code>datetime</code></dt><dd>Datum i čas začátku autorského čtení.</dd><dt><code>select</code></dt><dd>Výběr z možností v určeném pořadí, třeba měkká nebo pevná vazba.</dd><dt><code>image</code></dt><dd>Jeden obrázek pro obálku knihy.</dd><dt><code>gallery</code></dt><dd>Galerie skenů vybraných stran. Redaktor může změnit jejich pořadí.</dd><dt><code>file</code></dt><dd>Jeden soubor ke stažení, například kapitola v PDF.</dd><dt><code>files</code></dt><dd>Několik souborů v jednom poli pro mapové přílohy.</dd><dt><code>relation</code></dt><dd>Vazba na jeden nebo více záznamů jiného typu, například na autory.</dd><dt><code>repeater</code></dt><dd>Opakovatelná skupina polí pro název a popis každé kapitoly.</dd></dl>',
            ],
        ],
        'kontrola-hodnot-a-preklady' => [
            'title' => 'Kontrola hodnot a překlady',
            'blocks' => [
                '<p>U textu lze omezit délku, u čísel rozsah a u data nejdřívější a nejpozdější přípustnou hodnotu. U výběru určíte možnosti, jejich pořadí a případně výchozí volbu. Koncept lze uložit i s nevyplněnými poli, která jsou povinná pro publikaci.</p><p>Anotaci lze překládat, zatímco rok vydání může zůstat společný. Příznak „Překládat hodnotu“ se vztahuje na obsah pole. Pokud už v něm jsou data, změna způsobu ukládání jazykových verzí vyžaduje migraci.</p><p>U polí <code>text</code>, <code>integer</code>, <code>decimal</code>, <code>date</code>, <code>datetime</code> a <code>select</code> můžete vyžadovat jedinečnou hodnotu. U překládaného pole se duplicity kontrolují zvlášť v každém jazyce. U sdíleného ISBN se kontrolují napříč všemi publikacemi.</p><p>Neprázdnou hodnotu rezervuje i koncept nebo záznam v koši. Při zapnutí jedinečnosti se nejprve prověří stávající data. Takové pole nemůže mít předvyplněnou neprázdnou hodnotu.</p>',
            ],
        ],
        'relace-mezi-zaznamy' => [
            'title' => 'Relace mezi záznamy',
            'blocks' => [
                '<p>Pro vydavatele stačí jednoduchá relace. Pro autory povolíte více záznamů a určíte jejich pořadí. Vazby jsou společné pro všechny překlady knihy. Výběr se řídí cílovým typem a oprávněním redaktora.</p><p>Dokud pole obsahuje vazby, nelze změnit jejich cílový typ. Z více autorů můžete přejít na jednoho až ve chvíli, kdy u žádné knihy nezbývá víc než jedna vazba.</p><p>Na detailu knihy načte <code>related()</code> její autory. Opačným směrem vrátí <code>referencing()</code> stránkovaný seznam knih vybraného autora. V příkladu má typ Publikace klíč <code>publication</code> a pole s autory klíč <code>authors</code>.</p>',
                [
                    'file' => 'Vazby v obou směrech',
                    'id' => 'sample4-3',
                    'code' => $examples->load('ecosystem/cms-content-types/relace-mezi-zaznamy.txt'),
                ],
                '<p>Pro celý výpis knih lze autory načíst najednou přes <code>relatedForRecords()</code>. Pokud potřebujete jen jejich ID, stačí <code>relatedIdsForRecords()</code>.</p>',
            ],
        ],
        'opakovatelne-skupiny' => [
            'title' => 'Opakovatelné skupiny',
            'blocks' => [
                '<p>U obsahu knihy se opakuje název kapitoly, stručný popis a rozsah stran. Redaktor vyplní jednu položku pro každou kapitolu. Položky může přidávat, odebírat a měnit jejich pořadí přetažením.</p><p>Skupina obsahuje 1 až 20 vnitřních polí typu <code>text</code>, <code>textarea</code> nebo <code>richtext</code>. Limit se týká počtu polí uvnitř jedné položky. Překlady a povinné hodnoty se nastavují u jednotlivých vnitřních polí. Název kapitoly tak můžete překládat a rozsah stran ponechat společný.</p><p>Pokud má skupina klíč <code>chapters</code>, její položky v PHP načtete přes <code>$record-&gt;getRepeatedField(\'chapters\')</code>. Pokud některé vnitřní pole archivujete, dříve vyplněné hodnoty zůstanou uložené.</p>',
            ],
        ],
        'media-stitky-a-seo' => [
            'title' => 'Média, štítky a SEO',
            'blocks' => [
                '<p>U každého typu zvlášť můžete zapnout hlavní obrázek, galerii, přílohy a jazykové štítky. Vedle nich lze do formuláře vložit vlastní pole pro soubory. Obálka knihy pak může sloužit jako hlavní obrázek, zatímco pole <code>sample</code> obsahuje jedinou kapitolu v PDF.</p><p>Veřejná adresa, SEO a nastavení zobrazení mají samostatné přepínače. Pro vyhledávače lze vyplnit titulek stránky, popis a klíčová slova. Titulek samotného záznamu může mít až 255 znaků, SEO titulek až 180.</p><p>Redakce může záznam doporučit a určit, zda má šablona ukázat autora, datum vydání, hlavní obrázek, štítky, dobu čtení nebo možnost sdílení. O výsledné podobě rozhoduje šablona webu.</p>',
            ],
        ],
        'verejne-adresy' => [
            'title' => 'Veřejné adresy',
            'blocks' => [
                '<p>Publikace může mít detail na adrese <code>/publikace/dejiny-decina</code>. Základní cestu <code>publikace</code> nastavíte pro češtinu, pro angličtinu můžete použít <code>publications</code>. Záznam může být také zveřejněný bez vlastní adresy, třeba jako položka ve výpisu.</p><p>U vícesvazkové edice může základ adresy pocházet z jednoduché relace na edici. Pokud má vybraná edice adresu <code>/edice/sever</code>, může nový svazek dostat cestu <code>/edice/sever/dil-2</code>.</p><p>Edice musí mít aktivní kanonickou adresu ve stejném jazyce jako svazek. Českou adresou nelze nahradit chybějící anglickou. Editor kontroluje i to, zda na sobě základy adres nezávisí v kruhu.</p><p>Změna základu cesty ovlivní nově vytvářené adresy. Existující adresy se automaticky nepřepisují. Vypnutí veřejných URL zastaví vytváření a ruční změny adres, dosavadní rezervace zůstanou zachované.</p>',
            ],
        ],
        'opravneni-a-historie' => [
            'title' => 'Oprávnění a historie',
            'blocks' => [
                '<p>Správu definic můžete svěřit jiným lidem než práci se záznamy. Redaktor může mít u publikací právo vytvářet a upravovat vlastní záznamy, u autorů jen vybírat ze stávajících. Práva pro zobrazení, úpravu, vydání, smazání a obnovení lze omezit na vlastní záznamy.</p><p>Ve výpisu lze filtrovat podle jazyka, stavu vydání, hodnot polí i vazeb. Změna vlastníka má samostatné oprávnění.</p><p>Historie rozlišuje úpravy překladů, vydání, návrat do konceptu i změnu vlastníka. Záznam z koše se obnoví jako koncept. Smazaný obsahový typ se po obnovení vrátí jako neaktivní.</p>',
            ],
        ],
        'vypis-a-vyhledavani' => [
            'title' => 'Výpis a vyhledávání',
            'blocks' => [
                '<p>Služba <code>PublishedRecordReadModel</code> pracuje s jazykem z <code>PublicLocaleResolution</code>. Metoda <code>collection()</code> vrátí stránku zveřejněných záznamů. V katalogu lze současně hledat podle názvu knihy, anotace i jména autora a omezit výsledky na konkrétní roky.</p>',
                [
                    'file' => 'Hledání v katalogu',
                    'id' => 'sample9-1',
                    'code' => $examples->load('ecosystem/cms-content-types/vypis-a-vyhledavani.txt'),
                ],
                '<p>Parametr <code>filters</code> porovnává hodnoty polí, <code>relations</code> filtruje podle ID souvisejících záznamů. Pomocí <code>relationPresence</code> najdete i knihy bez přiřazeného autora. Výběr lze zúžit podle štítku nebo předat seznam <code>recordIds</code>. Prázdný seznam vrátí prázdný výsledek.</p><p>Metoda <code>selectIds()</code> vrací pouze identifikátory. Když výsledek hledání kombinuje několik typů obsahu, <code>recordsForTypes()</code> načte vybrané záznamy podle jejich typu a ID.</p>',
            ],
        ],
        'nahled-a-detail' => [
            'title' => 'Náhled a detail',
            'blocks' => [
                '<p>Pro stručné textové výsledky hledání slouží <code>summaries()</code>. Načte požadované hodnoty včetně opakovatelných skupin a vynechá média i štítky. Pro seznam s obálkou můžete vybrat jen potřebná pole a náhledový obrázek.</p>',
                [
                    'file' => 'Tři publikace s obálkou',
                    'id' => 'sample10-1',
                    'code' => $examples->load('ecosystem/cms-content-types/nahled-a-detail.txt'),
                ],
                '<p>Stejný výběr polí přijímají <code>collection()</code> a <code>others()</code>. Pro úplný detail použijte <code>record()</code>. Vrací záznam včetně galerie, příloh a štítků, nebo <code>null</code>, pokud záznam není veřejně dostupný.</p><p>Pro přepínač jazyků dodá <code>languageAlternatives()</code> adresy zveřejněných překladů. Do mapy webu můžete převzít URL a časy posledních změn z <code>sitemapEntries()</code>.</p>',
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
                '<p>Balíček vyžaduje Lemonade Framework <code>^2.0</code>, <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> <code>^2.0</code> a <a href="' . e($urls->path('ecosystem.cms-core')) . '">CMS Core</a> <code>^2.0</code>. Po instalaci spusťte migrace, synchronizujte oprávnění a publikujte soubory administrace.</p><p>Editor definic najdete na <code>&lt;admin-base&gt;/cms/content-types</code>. Vyžaduje oprávnění <code>cms.content-types.view</code> a <code>cms.content-types.manage_definitions</code>. Práva pro práci se záznamy přidělte pro každý typ samostatně.</p><p>Administrace i veřejný web sdílejí v rámci požadavku načtené definice. Pokud používáte souborovou cache, musí všechny instance aplikace zapisovat do stejného úložiště. Po uložení změn přes editor se katalog zneplatní a při dalším čtení se ověří revize definic.</p>',
            ],
        ],
    ],
];
