<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Core',
    'intro' => 'Společná pravidla pro koncepty, publikování překladů a veřejné adresy stránek, aktualit i vlastních typů obsahu.',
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
                '<p>Stránka i aktualita mohou mít stejný titulek. Pokud ale obě chtějí v češtině používat adresu <code>/vystavy</code>, může si ji v indexu kanonických URL rezervovat jen jeden záznam.</p><p>Při návštěvě stránky vyhodnotí <code>PublicCmsRouteResolver</code> jazyk, cestu a dostupnost příslušného modulu. Výsledek hledání sdílí v rámci požadavku s metodou <code>currentRoute()</code>.</p><p>Aplikace registruje pro každý obsluhovaný modul vlastní <code>PublicCmsRouteHandlerInterface</code>. Ten ověří dostupnost konkrétního překladu a předá data k vykreslení.</p>',
            ],
        ],
        'koncept-preklad-a-publikace' => [
            'title' => 'Koncept, překlad a publikace',
            'blocks' => [
                '<p>Záznam má vlastníka a historii změn. Redakce může český text zveřejnit a anglickou verzi zatím nechat jako koncept. <code>CmsContentReadModel</code> dodává editoru překlady, vlastníka i návrhy štítků.</p><p>Pro veřejný web určuje <code>PublishedContentScope</code>, které záznamy splňují podmínky zveřejnění. Přepínač jazyků může nabídnout jen dostupné překlady s vlastní kanonickou adresou.</p>',
            ],
        ],
        'obsah-bez-vlastni-stranky' => [
            'title' => 'Obsah bez vlastní stránky',
            'blocks' => [
                '<p>Například medailonek autora může být součástí detailu knihy, i když pro něj web nemá samostatnou stránku. Při nastavení <code>canonicalUrlEnabled: false</code> lze záznam zveřejnit bez vytvoření nové adresy.</p><p>Původní rezervace adres zůstanou zachované. Dokud je tato funkce vypnutá, nelze ručně měnit URL. Příklad adresy převzaté z jiného záznamu najdete u <a href="' . e($urls->path('ecosystem.cms-content-types')) . '#verejne-adresy">CMS Content Types</a>.</p>',
            ],
        ],
        'vlastni-modul' => [
            'title' => 'Vlastní modul',
            'blocks' => [
                '<p>V <code>CmsContentDefinition</code> modul určuje hlavní tabulku, překlady a základní cestu pro každý jazyk. Pokud několik typů používá stejnou tabulku, <code>rootScope()</code> omezí výběr na příslušné záznamy.</p><p>Vlastní pole se mohou ověřit a uložit přes <code>CmsContentValueWriter</code> ve stejné transakci jako zbytek záznamu. Pro dynamickou cestu lze dodat <code>CmsCanonicalRouteBaseProvider</code>. CMS Core ověří výslednou adresu a rezervuje ji.</p><p>Šablony mohou přes <code>PublishedContentInterface</code> číst ID, titulek, jazyk, URL a SEO údaje stejným způsobem u <a href="' . e($urls->path('ecosystem.cms-page')) . '">stránek</a>, <a href="' . e($urls->path('ecosystem.cms-news')) . '">aktualit</a> i <a href="' . e($urls->path('ecosystem.cms-content-types')) . '">vlastních typů</a>.</p>',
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
                '<p>V aplikaci zaregistrujte <code>CmsCoreServiceProvider</code>. Pro <code>PublicLocaleRegistryInterface</code> a <code>PublicModuleStateResolverInterface</code> připojte implementace, ze kterých CMS zjistí dostupné jazyky a stav modulů. Databázový index adres vznikne při <a href="' . e($urls->path('documentation.migrations')) . '">migraci</a>.</p>',
            ],
        ],
    ],
];
