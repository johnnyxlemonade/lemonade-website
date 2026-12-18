<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Sdílený hosting',
    'intro' => 'Na sdíleném hostingu si nejprve ověřím, co všechno poskytovatel umožní spustit mimo běžný webový požadavek. Podle toho vybírám způsob zpracování úloh i generování mapy webu.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/cli-commands.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'adresare-a-php' => [
            'title' => 'Adresáře a PHP',
            'blocks' => [
                '<p>Kořen domény nasměrujte do <code>public/</code>. Aplikace potřebuje zapisovat mimo veřejný adresář. Zkontrolujte <a href="' . e($urls->path('documentation.installation')) . '">verzi PHP a rozšíření</a> samostatně pro web a konzoli. Pokud na serveru není Composer, připravte závislosti předem v odpovídajícím prostředí.</p>',
            ],
        ],
        'kdyz-neni-k-dispozici-trvaly-proces' => [
            'title' => 'Když není k dispozici trvalý proces',
            'blocks' => [
                '<p>Pro malý katalog můžete ponechat synchronní zpracování a vytvářet sitemap při požadavku. Při rozesílání většího počtu zpráv zohledněte délku odpovědi. <code>queue:work</code> čeká i nad prázdnou frontou, proto se při pouhém spuštění z cronu mohou nechtěně překrývat další procesy.</p>',
            ],
        ],
        'jednorazova-udrzba' => [
            'title' => 'Jednorázová údržba',
            'blocks' => [
                '<p>Pokud poskytovatel umožňuje pravidelně spustit konzolový příkaz, můžete uklízet prošlé přenosy. Doplňte skutečnou cestu k projektu a k PHP pro CLI.</p>',
                [
                    'file' => 'Příklad crontabu',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/shared-hosting/jednorazova-udrzba.txt'),
                ],
            ],
        ],
        'velke-soubory' => [
            'title' => 'Velké soubory',
            'blocks' => [
                '<p>Limit jednoho požadavku ověřte v PHP i na webovém serveru. Velikost části musí ponechat prostor pro režii přenosu. Na disku přitom může být současně složený soubor i pracovní kopie pro validaci. <a href="' . e($urls->path('documentation.chunked-uploads')) . '">Příklad s přerušením přenosu</a>.</p>',
            ],
        ],
        'fronta-ktera-na-dalsi-praci-neceka' => [
            'title' => 'Fronta, která na další práci nečeká',
            'blocks' => [
                '<p>Když mi hosting dovolí spustit příkaz jednou za pár minut, můžu v něm zpracovat nanejvýš pět faktur. Do vlastního <a href="' . e($urls->path('documentation.cli-and-cron')) . '">konzolového příkazu</a> si předám <code>QueueBusInterface</code>. Používám frontu <code>invoices</code> z <a href="' . e($urls->path('documentation.queues')) . '">příkladu s fakturami</a>.</p>',
                [
                    'file' => 'Metoda příkazu',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/shared-hosting/fronta-ktera-na-dalsi-praci-neceka.txt'),
                ],
                '<p>Jakmile není co vyzvednout, <code>processNext()</code> vrátí <code>false</code> a příkaz skončí. Výjimku z obsluhy nechávám projít do konzole. Pět úloh je jen horní mez počtu. I jediná pomalá zásilka může překročit čas vyhrazený hostingem.</p>',
            ],
        ],
    ],
];
