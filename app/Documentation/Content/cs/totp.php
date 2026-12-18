<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Dvoufaktorové ověřování (TOTP)',
    'intro' => 'Po zadání hesla uživatel opíše šestimístný kód z ověřovací aplikace. V PHP s ním pracuji jako s řetězcem. Kdybych třeba kód 042817 převedl na číslo, přišel bych o první nulu.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Security/Totp/TotpVerifier.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'co-potrebuje-overovaci-sluzba' => [
            'title' => 'Co potřebuje ověřovací služba',
            'blocks' => [
                '<p>Metodě <code>verify()</code> předám tajný klíč uživatele, kód z formuláře a stejné nastavení, jaké jsem použil při zapnutí dvoufaktorového ověřování. V ukázce stačí výchozí hodnoty.</p>',
                [
                    'file' => 'Ověření kódu',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/totp/co-potrebuje-overovaci-sluzba.txt'),
                ],
            ],
        ],
        'casovy-krok' => [
            'title' => 'Časový krok',
            'blocks' => [
                '<p>Ve výchozím nastavení se kód mění každých 30 sekund. Co když ho uživatel opíše těsně před koncem intervalu a odešle o vteřinu později?</p><p><code>TotpVerifier</code> zkontroluje i kódy pro předchozí a následující interval. Po úspěšném ověření mi <code>matchedTimeStep()</code> řekne, ke kterému intervalu zadaný kód patřil.</p>',
            ],
        ],
        'opakovane-pouziti' => [
            'title' => 'Opakované použití',
            'blocks' => [
                '<p>Z platného kódu ještě nepoznám, jestli se s ním už někdo přihlásil. <code>TotpVerifier</code> si předchozí přihlášení nepamatuje.</p><p>Když <code>isValid()</code> vrátí <code>true</code>, pokusím se pro daný klíč uložit číslo intervalu z <code>matchedTimeStep()</code>. Kontrolu a zápis spojím do jedné operace. Pokud už záznam existuje, přihlášení odmítnu. To platí i v případě, že oba požadavky dorazí současně.</p><p>V <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> najdete i správu dvoufaktorového ověřování a záznamy o přihlášení. <a href="' . e($urls->path('documentation.rate-limiter')) . '">Počet pokusů o zadání kódu</a> můžete omezit zvlášť.</p>',
            ],
        ],
        'kdyz-se-kod-meni-tesne-pri-odeslani' => [
            'title' => 'Když se kód mění těsně při odeslání',
            'blocks' => [
                '<p>V testu si nastavím hodiny přes <code>ClockInterface</code> těsně před koncem intervalu a nechám je přejít do následujícího. Můžu tak ověřit stejný kód bez čekání u telefonu.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Pouze aktuální interval</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Výchozí nastavení</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Pouze aktuální interval',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/totp/kdyz-se-kod-meni-tesne-pri-odeslani.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Výchozí nastavení',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/totp/kdyz-se-kod-meni-tesne-pri-odeslani-2.txt'),
                ],
                '</div></div><p><code>$secret</code> je objekt <code>TotpSecret</code> a <code>$config</code> původní <code>TotpConfiguration</code>. Výchozí okno zkouší aktuální interval, pak předchozí a následující. U kódu z předchozího intervalu proto ukládám nalezený interval, nikoli ten, ve kterém server přijal požadavek.</p>',
            ],
        ],
        'kod-ma-spravnou-delku-a-presto-neprojde' => [
            'title' => 'Kód má správnou délku a přesto neprojde',
            'blocks' => [
                '<p>Porovnám nastavení použité při aktivaci s tím, co dostává ověřovací služba. <code>TotpConfiguration</code> rozlišuje algoritmus, délku intervalu a počet číslic. Podporuje šestimístné i osmimístné kódy. Při ladění stačí tyto údaje a čas, samotný kód ani tajný klíč do logu nepatří.</p>',
            ],
        ],
    ],
];
