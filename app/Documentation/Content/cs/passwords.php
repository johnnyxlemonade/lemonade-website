<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Práce s hesly',
    'intro' => 'Při změně pravidel pro nové heslo nechci uživateli znemožnit přihlášení tím původním. Kontrolu nového hesla a ověření uloženého hashe proto odděluji.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Security/BaseCrypt.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'nastaveni-noveho-hesla' => [
            'title' => 'Nastavení nového hesla',
            'blocks' => [
                '<p>Pravidlo <code>password()</code> přijímá 15 až 128 znaků v UTF-8. Zachovává i mezery na začátku a na konci. Při registraci ověřte i shodu s druhým polem.</p>',
                [
                    'file' => 'FormValidation',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/passwords/nastaveni-noveho-hesla.txt'),
                ],
            ],
        ],
        'ulozeni-a-overeni' => [
            'title' => 'Uložení a ověření',
            'blocks' => [
                '<p>Po úspěšné validaci uložte výsledek <code>encPassword()</code>. U přihlášení má <code>checkHash()</code> jako první argument uložený hash. Metody používejte společně, protože framework zpracovává i hesla delší než 72 bajtů.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Nové heslo</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Přihlášení</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Nové heslo',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/passwords/ulozeni-a-overeni.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Přihlášení',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/passwords/ulozeni-a-overeni-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'obnova-hashe' => [
            'title' => 'Obnova hashe',
            'blocks' => [
                '<p>Nový hash z druhé ukázky uložte k ověřenému účtu pouze v případě, že se vytvořil. Neplatný pokus o přihlášení nesmí přepsat původní údaj.</p>',
            ],
        ],
        'kdyz-uzivatel-zmeni-jediny-znak' => [
            'title' => 'Když uživatel změní jediný znak',
            'blocks' => [
                '<p>U dlouhého hesla zkontroluji i změnu na konci. Původní a změněný řetězec se mohou shodovat v prvních 72 bajtech. Právě proto v testu používám stejnou dvojici metod jako v aplikaci.</p>',
                [
                    'file' => 'Test s umělými vstupy',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/passwords/kdyz-uzivatel-zmeni-jediny-znak.txt'),
                ],
                '<p>Limit validačního pravidla se udává ve znacích, délka vstupu pro zpracování hashe v bajtech. U českého textu se tyto dvě hodnoty často liší. Stejný test proto pouštím i s diakritikou.</p>',
            ],
        ],
        'starsi-ucet' => [
            'title' => 'Starší účet',
            'blocks' => [
                '<p>Jestliže se pravidla od registrace změnila, při přihlášení nejdřív ověřím původní heslo proti uloženému hashi. <code>needsRehash()</code> odpovídá na otázku, zda aktualizovat uložený hash. O přijetí nově zvoleného hesla rozhoduje pravidlo <code>password()</code>.</p>',
            ],
        ],
    ],
];
