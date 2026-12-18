<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Prostředí a cache konfigurace',
    'intro' => 'Proč změna v konfiguraci funguje v konzoli a na webu pořád vidíte původní hodnotu? PHP na obou místech může dostat odlišné prostředí.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/configuration.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'ktera-hodnota-se-pouzije' => [
            'title' => 'Která hodnota se použije',
            'blocks' => [
                '<p>Následující definice přečte adresu z prostředí a při chybějící hodnotě použije místní adresu. Pro veřejný web ověřte výslednou adresu přímo na vygenerovaném odkazu.</p>',
                [
                    'file' => 'app/Config/App.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/configuration/App.yaml.txt'),
                ],
            ],
        ],
        'dva-vstupni-body' => [
            'title' => 'Dva vstupní body',
            'blocks' => [
                '<p>Při prvním produkčním spuštění se sestaví konfigurace pro příslušný vstup. Zpracované soubory najdete ve <code>storage/cache/framework/config/</code>.</p><dl class="field-types"><dt><code>application-http.cache</code></dt><dd>Konfigurace webu, včetně společné části.</dd><dt><code>application-cli.cache</code></dt><dd>Konfigurace konzole, včetně společné části.</dd></dl>',
            ],
        ],
        'kdy-se-cache-obnovi' => [
            'title' => 'Kdy se cache obnoví',
            'blocks' => [
                '<p>Sleduji obsah načítaných souborů a hodnoty proměnných, které při sestavení skutečně přišly na řadu. Změna nesouvisející proměnné nechá cache v platnosti. Po změně používané hodnoty se daná konfigurace sestaví při příštím startu. Dlouho běžící <a href="' . e($urls->path('documentation.workers')) . '">worker</a> tedy potřebuje nový start.</p>',
            ],
        ],
        'odkud-se-hodnota-vzala' => [
            'title' => 'Odkud se hodnota vzala',
            'blocks' => [
                '<p>Po změně v souboru <code>.env</code> někdy pořád vidím původní adresu. Prohlédnu si proto i proměnné předané přímo procesu. Pomocná třída <code>Env</code> hledá nejdřív v <code>$_ENV</code>, potom v <code>$_SERVER</code> a nakonec přes <code>getenv()</code>.</p>',
                [
                    'file' => 'Načtení hodnot v PHP',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/environment/odkud-se-hodnota-vzala.txt'),
                ],
                '<p>Z hodnoty <code>cs,en,cs</code> dostanu dva jazyky. <code>Env::list()</code> vynechá prázdné položky i duplicity. Tohle je přímé čtení v PHP. Do kontroly platnosti uložené konfigurace vstupují hodnoty použité při jejím sestavení.</p>',
            ],
        ],
        'co-se-stane-na-stagingu' => [
            'title' => 'Co se stane na stagingu',
            'blocks' => [
                '<p>Pro lokální vývoj rozpozná Lemonade <code>dev</code>, <code>development</code> a <code>local</code>. Testy používají <code>test</code> nebo <code>testing</code>. V těchto režimech se konfigurace načítá ze zdrojů. I hodnota <code>staging</code> spadne do produkčního režimu, stejně jako chybějící <code>APP_ENV</code>.</p><p>V produkci se při neplatné cache sestaví nová. Zacházím s ní stejně jako s konfigurací samotnou, protože může obsahovat i vyhodnocené přihlašovací údaje. Proto ji nedávám do veřejného adresáře.</p>',
            ],
        ],
    ],
];
