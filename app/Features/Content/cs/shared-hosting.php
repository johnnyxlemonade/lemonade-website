<?php

declare(strict_types=1);

return [
    'intro' => 'Na otázku, jestli na hostingu běží PHP, obvykle dostanu odpověď hned. Které PHP se spustí v cronu a po kolika sekundách ho hosting ukončí, to už se někdy hledá podstatně hůř. Přitom právě na tom může záviset, jestli ráno najdete v katalogu nové knihy.',
    'sections' => [
        'space' => [
            'title' => 'Co se musí vejít na disk',
            'blocks' => [
                '<p>Pro web i konzoli ověřím, že verze PHP odpovídá požadavkům instalace. Zkontroluju také rozšíření <code>fileinfo</code>, <code>mbstring</code>, <code>xmlwriter</code> a zvolený databázový ovladač. Webserver nasměruju do <code>public/</code>. Na logy, souborovou cache a nedokončené přenosy potřebuju zapisovatelný prostor mimo tento adresář.</p>',
                '<p>Přenos po částech pomůže s limitem jednoho požadavku. I část o velikosti 2 MiB se ale musí vejít do limitu včetně režie požadavku. A na disku nakonec potřebuju prostor pro celý soubor i pro další souběžné přenosy.</p>',
            ],
        ],
        'cron' => [
            'title' => 'Kolik práce stihne jeden běh',
            'blocks' => [
                '<p>Pro cache můžu využít soubory, pro frontu a omezení počtu požadavků MySQL nebo MariaDB. Tahle sestava se obejde bez Redisu. Pokud mám k dispozici cron, můžu pravidelně generovat sitemap, uklízet vypršené přenosy a spouštět worker s omezeným počtem úloh.</p>',
                '<p>Když hosting další procesy nepovoluje, zbývá synchronní zpracování a generování mapy při požadavku. Před nasazením si pak změřím, jak dlouho bude člověk po stisknutí tlačítka Uložit čekat třeba na odeslání e-mailu.</p>',
            ],
        ],
    ],
];
