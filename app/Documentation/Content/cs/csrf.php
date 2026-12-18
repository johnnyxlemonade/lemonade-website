<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CSRF u formulářů',
    'intro' => 'Při hledání příčiny odpovědi 419 začínám u stránky, která formulář vykreslila. Na straně controlleru pro odeslání se v tu chvíli ještě nic nestalo.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Ukázka · Odběr novinek',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Security/Csrf/CsrfMiddleware.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'formular-a-jeho-routa' => [
            'title' => 'Formulář a jeho routa',
            'blocks' => [
                '<p>Připojte <code>CsrfMiddleware</code> k POST routě. Při vykreslení formuláře vložte pomocí <code>csrfField()</code> skryté pole. V obou souborech zkontrolujte stejný název cílové routy.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Routing.php</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">form.php</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Routing.php',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/csrf/Routing.php.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'form.php',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/csrf/form.php.txt'),
                ],
                '</div></div>',
            ],
        ],
        'odeslani-z-javascriptu' => [
            'title' => 'Odeslání z JavaScriptu',
            'blocks' => [
                '<p>Při práci s <code>FormData</code> ponechte ve formuláři i skryté pole. Aplikace, která posílá JSON, může předat token v hlavičce <code>X-CSRF-Token</code>. Pro porovnání musí požadavek navázat na příslušnou session.</p>',
            ],
        ],
        'dva-ruzne-duvody-odmitnuti' => [
            'title' => 'Dva různé důvody odmítnutí',
            'blocks' => [
                '<p>U staršího formuláře ověřte, že mezi vykreslením a odesláním nezanikla původní session. Nově načtený formulář dostane aktuální token. Pokud kontrola projde a přijde stav <code>422</code>, hledejte chybu už ve <a href="' . e($urls->path('documentation.form-errors')) . '">validaci polí</a>.</p>',
            ],
        ],
        'ktery-token-se-kontroluje' => [
            'title' => 'Který token se kontroluje',
            'blocks' => [
                '<p>U formuláře s JavaScriptem se někdy sejdou dvě hodnoty. Jednu už obsahuje skryté pole <code>LEMONADE_CSRF</code>, druhou skript přidá do hlavičky <code>X-CSRF-Token</code>. Middleware nejdřív hledá hodnotu v poli formuláře. Pokud tam zůstal starý token, nová hlavička ho nepřepíše.</p>',
                [
                    'file' => 'Odeslání vykresleného formuláře',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/csrf/ktery-token-se-kontroluje.txt'),
                ],
                '<p>Příklad předpokládá, že <code>form</code> obsahuje pole z <code>csrfField()</code> a <code>message</code> je místo pro hlášení. U JSON požadavku posílám token v hlavičce. Odpověď middleware obsahuje <code>X-CSRF-Token</code> i při neshodě. Před opakováním zápisu nechám uživatele údaje zkontrolovat.</p>',
            ],
        ],
    ],
];
