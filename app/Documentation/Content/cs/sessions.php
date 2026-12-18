<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Session a jednorázové zprávy',
    'intro' => 'Po uložení článku přesměruji redaktora na detail. Zprávu o úspěšném zápisu chci ukázat jen při prvním načtení stránky.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'uloziste-a-cookie' => [
            'title' => 'Úložiště a cookie',
            'blocks' => [
                '<p>Framework podporuje nativní PHP session, soubory, databázi a Redis. Pro úpravu nastavení připojte modul <code>Session</code> do části <code>http</code>. Při spuštění živé session se prodlouží platnost cookie i záznamu na serveru.</p>',
                [
                    'file' => 'Session.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/sessions/Session.yaml.txt'),
                ],
            ],
        ],
        'co-ma-zustat-a-co-ma-zmizet' => [
            'title' => 'Co má zůstat a co má zmizet',
            'blocks' => [
                '<p>Pro běžná data použijte <code>SessionInterface</code>. Zprávu předanou přes <code>FlashBagInterface</code> vyzvedněte na cílové stránce přes <code>pull()</code>. Tím ji zároveň odstraníte.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Před přesměrováním</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Na cílové stránce</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Před přesměrováním',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/sessions/co-ma-zustat-a-co-ma-zmizet.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Na cílové stránce',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/sessions/co-ma-zustat-a-co-ma-zmizet-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'kdyz-se-zprava-nezobrazi' => [
            'title' => 'Když se zpráva nezobrazí',
            'blocks' => [
                '<p>Při prvním načtení ověřte zachování stejné session a místo, kde se zpráva vybírá. Pokud ji načte layout přes <code>pull()</code>, v detailu už pod stejným klíčem nebude. Pro pouhé přečtení slouží <code>get()</code>.</p>',
            ],
        ],
        'co-se-ma-zachovat-po-prihlaseni' => [
            'title' => 'Co se má zachovat po přihlášení',
            'blocks' => [
                '<p>Čtenář si před přihlášením zvolil češtinu. Po ověření hesla mu chci jazyk ponechat a zároveň ukončit platnost původního identifikátoru.</p>',
                [
                    'file' => 'Po úspěšném ověření',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/sessions/co-se-ma-zachovat-po-prihlaseni.txt'),
                ],
                '<p><code>regenerate(true)</code> přenese data a zruší původní záznam. U <code>regenerate(false)</code> zůstává starý záznam platný až do vypršení. Při odhlášení používám <code>destroy()</code>. Samotné <code>clear()</code> vymaže hodnoty a ponechá stejnou identitu i cookie.</p>',
            ],
        ],
        'ctenar-zavrel-prohlizec' => [
            'title' => 'Čtenář zavřel prohlížeč',
            'blocks' => [
                '<p>Session má vlastní dobu platnosti. Při úspěšném <code>start()</code> živé relace se obnoví platnost cookie i záznamu na serveru. Jestli se po nasazení uživatelé znovu přihlašují, podívám se i na to, zda nová verze pořád vidí původní úložiště. Samotná cookie bez platného záznamu nestačí.</p>',
            ],
        ],
    ],
];
