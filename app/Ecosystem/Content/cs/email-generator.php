<?php

declare(strict_types=1);

use App\EmailDemo\EmailDemoBlock;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Email Generator',
    'intro' => 'Potvrzení objednávky posílám zákazníkovi hned po nákupu. Když mi pak zavolá, že e-mail omylem smazal, můžu mu ho poslat znovu z konzole. V obou případech použiju stejnou šablonu.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/email-generator',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'vyzkouset-generator' => [
            'title' => 'Vyzkoušet generátor',
            'blocks' => [new EmailDemoBlock()],
        ],
        'potvrzeni-objednavky' => [
            'title' => 'Potvrzení objednávky',
            'blocks' => [
                '<p>V ukázce jsem si přes <code>create()</code> založil zprávu v češtině. V seznamu doručené pošty se vedle předmětu může objevit i věta „Objednávku č. 1208 jsme přijali.“ Tu jsem zadal do <code>preheader</code>. Parametr <code>title</code> nastavuje titulek HTML dokumentu. Předmět vyplním zvlášť, až budu zprávu odesílat.</p>',
                [
                    'file' => 'Tělo zprávy',
                    'id' => 'sample0-1',
                    'code' => $examples->load('ecosystem/email-generator/potvrzeni-objednavky.txt'),
                ],
                '<p>Co když si zákazník přijde pro zboží osobně? Číslo objednávky i seznam položek zůstanou stejné, jen místo odkazu na sledování zásilky přidám adresu prodejny a otevírací dobu.</p>'
                . '<p>Společnou část si proto uložím do proměnné a z ní sestavím obě verze. Každá úprava vrací nový dokument. Když zavolám jen <code>$email->text($text);</code> a výsledek si neuložím, v původním dokumentu ten odstavec nenajdu. Při samostatném volání tedy píšu <code>$email = $email->text($text);</code>.</p>',
            ],
        ],
        'komponenty-a-spolecne-casti' => [
            'title' => 'Komponenty a společné části',
            'blocks' => [
                '<p>Položky objednávky vypíšu do tabulky <code>Table</code>. U dopravy a platby mi stačí dvojice údajů, třeba „Způsob platby“ a „Převodem“. Na to používám <code>KeyValue</code>. Fakturační a dodací adresu můžu dát vedle sebe do responzivních sloupců pomocí <code>Columns</code>.</p>'
                . '<p>Stejným podpisem a kontaktem na prodejnu končím i e-mail o vyřízení reklamace. Obojí si proto dám do jedné třídy, která implementuje <code>CompositionInterface</code>, a použiju ji v obou zprávách.</p>'
                . '<p>V <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/docs/api.md">referenci API</a> najdete i další komponenty pro obrázky, seznamy, skupiny tlačítek, citace a adresy.</p>',
            ],
        ],
        'preklady-a-formatovani' => [
            'title' => 'Překlady a formátování',
            'blocks' => [
                '<p>V ukázce výš jsem napsal texty rovnou česky. Kdybych v <code>create()</code> změnil jen jazyk na angličtinu, zákazníkovi by pořád přišlo „Objednávka č. 1208“.</p>'
                . '<p>Pro vícejazyčnou šablonu použiju <code>Translation</code>. Předám mu klíč překladu a hodnoty, které chci do textu dosadit, v tomhle případě číslo objednávky. Překlad se načte až při vykreslení zprávy. Z jednoho příkazu tak můžu postupně odeslat české i anglické potvrzení a jazyk aplikace přitom zůstane stejný.</p>'
                . '<p>Když chci přímo ve větě zvýraznit číslo objednávky nebo z něj udělat odkaz na detail, použiju <code>RichText</code> a <code>TextRun</code>. U odkazu je potřeba uvést celou adresu včetně <code>https://</code> nebo <code>http://</code>.</p>',
            ],
        ],
        'html-a-odeslani' => [
            'title' => 'HTML a odeslání',
            'blocks' => [
                '<p>Po zavolání <code>render()</code> mám v proměnné <code>$html</code> tělo e-mailu. Email Generator pro rozložení používá tabulky, styly zapisuje přímo k prvkům a pro Outlook připraví i alternativní zápis. Jak zpráva vypadá, si radši ověřím přímo v poštovních klientech, ve kterých ji budou zákazníci číst.</p>'
                . '<p>U faktury v PDF je snadné na jednu věc zapomenout. Přes <code>AttachmentList</code> můžu v těle e-mailu vypsat název souboru, ale samotné PDF ještě musím přiložit při sestavování MIME zprávy. V aplikaci taky nastavím příjemce, předmět a způsob odeslání.</p>',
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
                '<p>Do <code>app/Config/Providers.yaml</code> přidejte <code>Lemonade\\EmailGenerator\\EmailServiceProvider</code>. Pokud chcete stejnou šablonu používat na webu i z konzole, zařaďte <code>Providers</code> do části <code>shared</code> v souboru <code>app/Config/Config.yaml</code>. Jestli si providery vybíráte sami, ponechte mezi nimi i <code>LocalizationServiceProvider</code>.</p>'
                . '<p>V repozitáři balíčku si můžete příkazem <code>composer examples</code> vygenerovat <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/examples/README.md">ukázkové e-maily</a>. Výsledné HTML soubory najdete v adresáři <code>examples/html/</code>.</p>',
            ],
        ],
    ],
];
