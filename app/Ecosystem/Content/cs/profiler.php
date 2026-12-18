<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples, SiteAssets $assets): array => [
    'heading' => 'Profiler',
    'intro' => 'Časová osa HTTP požadavku, SQL dotazy a doba vykreslování šablon. V historii můžete porovnat opakovaná volání stejné routy.',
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
                '<p>Po načtení HTML stránky uvidíte ve spodní liště stav odpovědi, celkový čas, nejvyšší spotřebu paměti PHP a počet SQL dotazů. Z lišty můžete otevřít konkrétní dotaz nebo přejít na celý záznam požadavku.</p><figure class="package-screens"><div class="d-flex flex-wrap gap-3" role="group" aria-label="Ukázky Profileru"><a href="' . e($assets->getProfilerImage('toolbar')) . '" data-alt="Panel databázových dotazů otevřený nad lištou Profileru">Lišta</a><a href="' . e($assets->getProfilerImage('history')) . '" data-alt="Historie požadavků s filtrem podle stavu, metody a času">Historie</a><a href="' . e($assets->getProfilerImage('detail')) . '" data-alt="Časový rozpis požadavku a porovnání s předchozími voláními">Detail</a><a href="' . e($assets->getProfilerImage('detail-dark')) . '" data-alt="Detail požadavku ve tmavém režimu">Tmavý režim</a></div><a class="d-block" href="' . e($assets->getProfilerImage('toolbar')) . '"><img class="img-fluid" width="800" height="500" src="' . e($assets->getProfilerImage('toolbar')) . '" alt="Panel databázových dotazů otevřený nad lištou Profileru"></a></figure><p>Pokud stránka po načtení lišty získává další data přes <code>fetch</code> nebo <code>XMLHttpRequest</code>, v panelu HTTP najdete i tyto požadavky. Musí směřovat na stejný protokol, doménu a port a mít vlastní profil. Rozhraní je dostupné česky a anglicky.</p>',
            ],
        ],
        'casova-osa-a-sablony' => [
            'title' => 'Časová osa a šablony',
            'blocks' => [
                '<p>Detail požadavku ukazuje, kterou routu aplikace vybrala a jaký controller zavolala. Na časové ose můžete sledovat načtení konfigurace, registraci služeb, zpracování akce i vykreslování PHP šablon.</p><p>Panel vykreslování uvádí časy jednotlivých volání v milisekundách nebo mikrosekundách. Některé intervaly se překrývají, takže jejich prostý součet může přesáhnout celkovou dobu požadavku.</p><p>Další panely obsahují informace o relaci, serveru, PHP a balíčcích nainstalovaných přes Composer.</p>',
            ],
        ],
        'sql-a-opakovane-dotazy' => [
            'title' => 'SQL a opakované dotazy',
            'blocks' => [
                '<p>Při výpisu dvaceti knih může aplikace jedním dotazem načíst seznam a potom pro každou knihu zvlášť dohledávat autora. V panelu databáze uvidíte, kolikrát se stejný dotaz opakoval a odkud ho aplikace volala.</p><p>Profiler seskupuje dotazy podle jejich struktury. Rozdílná ID knih tak zůstanou v jedné skupině. Při třech a více opakováních stejného tvaru <code>SELECT</code> upozorní na možné N+1. Zda lze dotazy sloučit, záleží na kódu, který je volá.</p><p>Detail uchovává původní SQL, pořadí parametrů, jejich hodnoty a typy v PHP. Pro čtení dosadí dostupné hodnoty do dotazu, aniž by ho znovu spustil. Za pomalý se ve výchozím nastavení považuje dotaz od 100 ms.</p>',
            ],
        ],
        'historie-a-porovnani' => [
            'title' => 'Historie a porovnání',
            'blocks' => [
                '<p>Na adrese <code>/_lemonade/profiler</code> lze hledat podle názvu routy, vzoru cesty nebo controlleru. Výběr můžete omezit podle HTTP metody, stavového kódu a času. Na stránce se zobrazí nejvýše 25 záznamů.</p><p>Odkaz <code>/_lemonade/profiler/request/{id}</code> otevře uložený detail. Jakmile existuje alespoň pět dřívějších dokončených požadavků se stejnou pojmenovanou routou a HTTP metodou, objeví se také porovnání s jejich průměrem.</p><p>Vedle celkové doby se porovnává počet SQL dotazů a čas strávený v databázi. Po úpravě výpisu knih tak můžete zkontrolovat, jestli počet dotazů klesl a jak se to projevilo na době odezvy.</p>',
            ],
        ],
        'ukladani-a-limity' => [
            'title' => 'Ukládání a limity',
            'blocks' => [
                '<p>Ve výchozím nastavení se uchovává nejvýše 100 profilů po dobu jedné hodiny. Na jeden požadavek připadá nejvýše 200 podrobných záznamů SQL a 200 volání při vykreslování. Celkový počet a čas SQL dotazů zahrnují i dotazy nad tímto limitem.</p><p>Jeden uložený profil může mít nejvýše 1 MiB. Pro vložení lišty kontroluje Profiler HTML do velikosti 2 MiB. Vlastní limity nastavíte v kořenovém kontejneru před spuštěním jádra aplikace.</p>',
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
                '<p>Balíček vyžaduje PHP 8.3 nebo novější a Lemonade Framework <code>^2.0</code>. Na konec seznamu v <code>app/Config/Providers.yaml</code> přidejte <code>Lemonade\\Profiler\\ProfilerServiceProvider</code>. Pokud máte vlastní <code>Config.yaml</code>, musí být <code>Providers</code> v části <code>shared</code>.</p>',
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample5-2',
                    'code' => $examples->load('ecosystem/profiler/Providers.yaml.txt'),
                ],
                '<p>Registrací provideru se měření zapne i při vypnutém <code>APP_DEBUG</code> a v prostředí <code>production</code>. Pokud balíček instalujete jen přes <code>--dev</code>, v prostředí s <code>composer install --no-dev</code> vynechte také jeho registraci.</p><p>Uložené profily i lišta mohou obsahovat celé SQL dotazy a hodnoty parametrů. Profiler nemá vlastní přihlášení. Na veřejném webu měření vypněte nebo přístup k profilovaným stránkám, úložišti a všem cestám pod <code>/_lemonade/profiler</code> omezte na oprávněné uživatele. <a href="https://github.com/johnnyxlemonade/profiler/blob/main/docs/activation.md">Nastavení přístupu</a> popisuje i omezení na úrovni reverzní proxy.</p><p>Pokud chcete provider ponechat zaregistrovaný a měření vypnout, nastavte před spuštěním jádra <code>enabled: false</code>. Profiler pak nebude ukládat požadavky, přidávat lištu ani obsluhovat vlastní adresy.</p>',
                [
                    'file' => 'Vypnutí měření',
                    'id' => 'sample5-6',
                    'code' => $examples->load('ecosystem/profiler/instalace-2.txt'),
                ],
            ],
        ],
    ],
];
