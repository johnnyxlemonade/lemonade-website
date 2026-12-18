<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Email Generator',
    'intro' => 'HTML e-maily s překlady, responzivními sloupci a úpravami pro Outlook. Stejnou šablonu může použít web i konzolový příkaz.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/email-generator',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'potvrzeni-objednavky' => [
            'title' => 'Potvrzení objednávky',
            'blocks' => [
                '<p>Metoda <code>create()</code> založí dokument pro zvolený jazyk. Hodnota <code>preheader</code> se může zobrazit v náhledu doručené zprávy. Parametr <code>title</code> určuje titulek HTML dokumentu. Předmět e-mailu se nastavuje zvlášť při sestavení zprávy.</p>',
                [
                    'file' => 'Tělo zprávy',
                    'id' => 'sample0-1',
                    'code' => $examples->load('ecosystem/email-generator/potvrzeni-objednavky.txt'),
                ],
                '<p>Každá úprava vrací nový dokument. Když si uložíte společný začátek zprávy, můžete z něj sestavit dvě verze s odlišným závěrem. Při samostatném volání metody si její výsledek uložte.</p>',
            ],
        ],
        'komponenty-a-spolecne-casti' => [
            'title' => 'Komponenty a společné části',
            'blocks' => [
                '<p>Pro položky objednávky je k dispozici <code>Table</code>, pro dvojice názvů a hodnot <code>KeyValue</code>. Dokument může obsahovat i obrázky, seznamy, skupiny tlačítek, citaci, podpis s kontaktem nebo adresu. <code>Columns</code> umožňuje rozdělit část zprávy do responzivních sloupců.</p><p>Často používané části, třeba podpis a kontaktní údaje, lze spojit přes <code>CompositionInterface</code> a vkládat je do více zpráv. Přehled možností jednotlivých komponent je v <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/docs/api.md">referenci API</a>.</p>',
            ],
        ],
        'preklady-a-formatovani' => [
            'title' => 'Překlady a formátování',
            'blocks' => [
                '<p>Pomocí <code>RichText</code> a <code>TextRun</code> lze v jedné větě zvýraznit číslo objednávky nebo přidat odkaz. Odkazy používají absolutní adresy HTTP nebo HTTPS.</p><p>Objekt <code>Translation</code> uchovává klíč a hodnoty pro dosazení. Text se přeloží až při vykreslení podle jazyka konkrétní zprávy. Globální jazyk aplikace se tím nezmění.</p>',
            ],
        ],
        'html-a-odeslani' => [
            'title' => 'HTML a odeslání',
            'blocks' => [
                '<p>Výsledkem <code>render()</code> je HTML s tabulkovým rozložením, styly přímo u prvků a alternativním zápisem pro Outlook. Vzhled závisí i na poštovním klientovi.</p><p>Seznam <code>AttachmentList</code> zobrazí údaje o přílohách v těle zprávy. Samotné soubory připojí aplikace při sestavení MIME zprávy. Ta také určuje příjemce, předmět a způsob odeslání.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/email-generator/instalace.txt'),
                ],
                '<p>Do <code>app/Config/Providers.yaml</code> přidejte <code>Lemonade\\EmailGenerator\\EmailServiceProvider</code>. Pokud zprávy sestavujete na webu i z konzole, uveďte <code>Providers</code> v části <code>shared</code> souboru <code>Config.yaml</code>. Při vlastním výběru providerů ponechte zapnutý také <code>LocalizationServiceProvider</code>.</p><p>V repozitáři balíčku lze příkazem <code>composer examples</code> vygenerovat <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/examples/README.md">ukázkové zprávy</a> do adresáře <code>examples/html/</code>.</p>',
            ],
        ],
    ],
];
