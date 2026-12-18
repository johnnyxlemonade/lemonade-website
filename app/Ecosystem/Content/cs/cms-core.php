<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Core',
    'intro' => 'Českou verzi pozvánky na výstavu už můžu zveřejnit, na anglický překlad ještě čekám. U aktuality, stránky i knihy v katalogu řeším totéž. Pravidla pro práci s koncepty, zveřejňování překladů a přidělování adres jsem proto dal do CMS Core.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/cms-core',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'ktery-modul-obslouzi-adresu' => [
            'title' => 'Který modul obslouží adresu',
            'blocks' => [
                '<p>Na webu mám stránku „Výstavy“ s přehledem výstav na celý rok. Redaktor teď píše aktualitu se stejným titulkem. Titulek klidně necháme, ale českou adresu <code>/vystavy</code> už má v indexu kanonických URL rezervovanou stránka. Pro aktualitu vybereme jinou.</p><p>Když někdo otevře přehled výstav, <code>PublicCmsRouteResolver</code> podle jazyka a cesty dohledá, kterému modulu adresa patří, a ověří, jestli je modul dostupný. Pokud během stejného požadavku zavolám <code>currentRoute()</code>, dostanu výsledek tohohle hledání.</p><p>Pro každý modul, jehož obsah chci na webu zobrazit, zaregistruju vlastní implementaci <code>PublicCmsRouteHandlerInterface</code>. Ta ještě ověří, jestli je požadovaný překlad dostupný, a předá data k vykreslení.</p>',
            ],
        ],
        'koncept-preklad-a-publikace' => [
            'title' => 'Koncept, překlad a publikace',
            'blocks' => [
                '<p>Redaktor zveřejnil českou pozvánku. Anglickou už má rozepsanou, ale zatím ji uložil jako koncept. V editoru se může vrátit k oběma verzím. Překlady, údaje o vlastníkovi záznamu a návrhy štítků načítá editor přes <code>CmsContentReadModel</code>. U záznamu se vede i historie změn.</p><p>Na webu se zatím čtenář dostane jen k české pozvánce. Které záznamy splňují podmínky zveřejnění, určuje <code>PublishedContentScope</code>. Odkaz na anglickou verzi přidám do přepínače jazyků, až bude překlad zveřejněný a bude mít vlastní kanonickou adresu.</p>',
            ],
        ],
        'obsah-bez-vlastni-stranky' => [
            'title' => 'Obsah bez vlastní stránky',
            'blocks' => [
                '<p>V katalogu chci pod anotací knihy zobrazit krátký medailonek autora. Redaktor ho má uložený jako samostatný záznam, ale na webu pro něj vlastní stránku nepotřebuju. U autorů proto nastavím <code>canonicalUrlEnabled: false</code>. Medailonek pak můžu zveřejnit, aniž by pro něj vznikla nová adresa.</p><p>Co když už někteří autoři vlastní adresu měli? Původní adresy zůstanou rezervované. Dokud je vytváření adres vypnuté, nemůžu je ani ručně upravovat. U <a href="' . e($urls->path('ecosystem.cms-content-types')) . '#verejne-adresy">CMS Content Types</a> ukazuju ještě jiný případ, kdy základ adresy knihy přebírám z adresy její edice.</p>',
            ],
        ],
        'vlastni-modul' => [
            'title' => 'Vlastní modul',
            'blocks' => [
                '<p>Když píšu vlastní modul pro katalog, v <code>CmsContentDefinition</code> určím hlavní tabulku, způsob ukládání překladů a základní cestu pro každý jazyk. Pokud mám knihy i autory v jedné tabulce, přes <code>rootScope()</code> omezím výběr jen na knihy.</p><p>ISBN a rok vydání můžu přes <code>CmsContentValueWriter</code> ověřit a uložit ve stejné transakci jako zbytek záznamu. Když se má základ adresy odvíjet od vybrané edice, dodám vlastní implementaci <code>CmsCanonicalRouteBaseProvider</code>. Výslednou adresu zkontroluje a rezervuje CMS Core.</p><p>V šabloně výsledků hledání potřebuju u každé položky titulek a odkaz. Přes <code>PublishedContentInterface</code> se k nim i k ID, jazyku a SEO údajům dostanu stejně u <a href="' . e($urls->path('ecosystem.cms-page')) . '">stránek</a>, <a href="' . e($urls->path('ecosystem.cms-news')) . '">aktualit</a> i <a href="' . e($urls->path('ecosystem.cms-content-types')) . '">vlastních typů obsahu</a>.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-core/instalace.txt'),
                ],
                '<p>V aplikaci zaregistrujte <code>CmsCoreServiceProvider</code>. Přes <code>PublicLocaleRegistryInterface</code> si CMS zjistí, které jazyky web nabízí, a přes <code>PublicModuleStateResolverInterface</code> ověří stav modulů. Každému rozhraní přiřaďte v DI kontejneru odpovídající implementaci. Nakonec spusťte <a href="' . e($urls->path('documentation.migrations')) . '">migraci</a>, která v databázi vytvoří index kanonických adres.</p>',
            ],
        ],
    ],
];
