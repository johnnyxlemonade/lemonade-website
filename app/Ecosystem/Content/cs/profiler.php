<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples, SiteAssets $assets): array => [
    'heading' => 'Profiler',
    'intro' => 'Když se stránka načítá pomalu, zajímá mě, kde se ten čas ztratil. V Profileru si proto vedle celkové doby zpracování požadavku můžu prohlédnout i jednotlivé SQL dotazy a časy vykreslování šablon.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/profiler',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'lista-na-strance' => [
            'title' => 'Lišta na stránce',
            'blocks' => [
                '<p>Většinou mi pro začátek stačí pohled na lištu dole na stránce. Vedle stavového kódu HTTP odpovědi vidím, jak dlouho trvalo zpracování požadavku, kolik paměti PHP využilo ve špičce a kolik SQL dotazů se provedlo. Přímo z lišty si můžu otevřít konkrétní dotaz nebo detail celého požadavku.</p>'
                . '<p>V panelu HTTP najdete i požadavky, které stránka odešle přes <code>fetch</code> nebo <code>XMLHttpRequest</code> po načtení lišty. Každý z nich musí mít vlastní profil. Protokol, doména i port se musí shodovat s adresou stránky.</p>'
                . '<p>Lištu i stránky Profileru můžete přepnout do češtiny nebo angličtiny.</p>',
            ],
        ],
        'casova-osa-a-sablony' => [
            'title' => 'Časová osa a šablony',
            'blocks' => [
                '<p>V detailu požadavku najdete název routy a controller, který aplikace zavolala. Na časové ose je vidět, kolik času zabralo načtení konfigurace, registrace služeb, samotná akce controlleru a vykreslení šablon.</p>'
                . '<p>U šablon pozor na sčítání časů. Když výpis knih zabere 12 ms a z toho 8 ms připadne na šablony jednotlivých knih, pořád je to dohromady 12 ms. Při prostém součtu všech řádků se tak můžete dostat i nad dobu zpracování celého požadavku.</p>'
                . '<p>Panel vykreslování uvádí čas každého volání v milisekundách nebo mikrosekundách. V dalších panelech najdete údaje o relaci, serveru, PHP a balíčcích nainstalovaných přes Composer.</p>',
            ],
        ],
        'sql-a-opakovane-dotazy' => [
            'title' => 'SQL a opakované dotazy',
            'blocks' => [
                '<p>Na stránce vypisuji dvacet knih a v liště vidím 21 SQL dotazů. Kde se jich tolik vzalo? Jedním dotazem jsem načetl knihy a pak jsem ve smyčce pro každou zvlášť dohledal autora. V panelu databáze se můžu podívat, odkud se ten dotaz volá a kolikrát se provedl.</p>'
                . '<p>Dotazy, které se liší jen hodnotou ID, najdete v jedné skupině. Jakmile se <code>SELECT</code> stejného tvaru provede alespoň třikrát, Profiler upozorní na možné N+1. Jestli má smysl načíst všechny autory najednou, už musím posoudit podle toho, co ve smyčce dělám.</p>'
                . '<p>V detailu zůstává původní SQL i parametry v pořadí, v jakém je aplikace předala databázi. U každého parametru vidíte hodnotu a její typ v PHP. Pro snazší čtení Profiler dosadí dostupné hodnoty přímo do SQL. Dotaz přitom znovu nespouští.</p>'
                . '<p>Ve výchozím nastavení označí jako pomalý každý dotaz, který trval alespoň 100 ms.</p>',
            ],
        ],
        'historie-a-porovnani' => [
            'title' => 'Historie a porovnání',
            'blocks' => [
                '<p>Historii otevřete na adrese <code>/_lemonade/profiler</code>. Hledat můžete podle názvu routy, vzoru cesty nebo controlleru. Výsledky se dají filtrovat podle HTTP metody, stavového kódu a času. Na jednu stránku se vejde 25 záznamů.</p>'
                . '<p>Každý uložený požadavek má vlastní adresu <code>/_lemonade/profiler/request/{id}</code>. Pokud už je v historii alespoň pět starších dokončených požadavků se stejným názvem routy a stejnou HTTP metodou, v detailu uvidíte i porovnání s jejich průměrem.</p>'
                . '<p>U výpisu knih mě po úpravě zajímá, o kolik klesl počet dotazů, kolik času teď zabere práce s databází a jestli se vůbec zkrátila doba zpracování celého požadavku. V porovnání jsou všechny tři údaje.</p>',
            ],
        ],
        'ukladani-a-limity' => [
            'title' => 'Ukládání a limity',
            'blocks' => [
                '<p>Profiler ve výchozím nastavení uchovává nejvýš 100 profilů po dobu jedné hodiny. Pro každý požadavek je limit 200 podrobných záznamů SQL a 200 volání šablon. Když aplikace provede 230 dotazů, detail si otevřete jen u 200 z nich. Do celkového počtu i času se ale započítá všech 230.</p>'
                . '<p>Jeden uložený profil může mít nejvýš 1 MiB. Při vkládání lišty Profiler kontroluje HTML odpovědi do velikosti 2 MiB.</p>'
                . '<p>Limity nastavíte v kořenovém kontejneru před spuštěním jádra aplikace. V téhle ukázce nechávám v historii až 250 profilů po dobu dvou hodin. Limit pro ukládání podrobností zvyšuji na 300 SQL dotazů na požadavek a hranici pro pomalý dotaz snižuji na 50 ms.</p>',
                [
                    'file' => 'Dvě hodiny historie a hranice 50 ms',
                    'id' => 'sample4-2',
                    'code' => $examples->load('ecosystem/profiler/ukladani-a-limity.txt'),
                ],
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/profiler/instalace.txt'),
                ],
                '<p>Profiler vyžaduje PHP 8.3 nebo novější a Lemonade Framework <code>^2.0</code>. Na konec seznamu providerů v <code>app/Config/Providers.yaml</code> přidejte <code>Lemonade\\Profiler\\ProfilerServiceProvider</code>. Pokud používáte vlastní <code>app/Config/Config.yaml</code>, zkontrolujte, že máte <code>Providers</code> v seznamu <code>shared</code>.</p>',
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample5-2',
                    'code' => $examples->load('ecosystem/profiler/Providers.yaml.txt'),
                ],
                '<p><strong>Profiler měří i při vypnutém <code>APP_DEBUG</code>.</strong> Jakmile provider zaregistrujete, měření se ve výchozím nastavení spustí i v prostředí <code>production</code>. Pokud jste balíček přidali přes <code>--dev</code> a na serveru spouštíte <code>composer install --no-dev</code>, vynechte tam i registraci provideru.</p>'
                . '<p>V liště i v uložených profilech se můžou objevit celé SQL dotazy včetně hodnot parametrů. Profiler nemá vlastní přihlášení. Na veřejném webu proto měření vypněte nebo omezte přístup k profilovaným stránkám, úložišti a všem adresám pod <code>/_lemonade/profiler</code> včetně samotné historie.</p>'
                . '<p>Na oprávnění u jednotlivých rout bych tady nespoléhal. Middleware Profileru obslouží svoje adresy dřív, než se aplikace dostane k routování. Přístup můžete omezit už na <a href="https://github.com/johnnyxlemonade/profiler/blob/main/docs/activation.md">reverzní proxy</a>.</p>'
                . '<p>Pokud chcete provider nechat zaregistrovaný, nastavte v kořenovém kontejneru před spuštěním jádra <code>enabled: false</code>. Profiler pak nebude měřit požadavky, přidávat do odpovědi lištu ani hlavičky a přestane obsluhovat vlastní adresy.</p>',
                [
                    'file' => 'Vypnutí měření',
                    'id' => 'sample5-6',
                    'code' => $examples->load('ecosystem/profiler/instalace-2.txt'),
                ],
            ],
        ],
    ],
];
