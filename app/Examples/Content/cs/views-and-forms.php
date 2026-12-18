<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Proč se chyba e-mailu někdy vůbec neukáže?',
    'intro' => 'V první záložce nechám otevřený formulář. Ve druhé se odhlásím. Když se vrátím a odešlu chybnou adresu, záleží na tom, jestli je původní token ještě platný.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Odběr novinek" hidden><button type="button" aria-controls="variant-views-a-formulare-0" aria-pressed="true">Neplatný token</button><button type="button" aria-controls="variant-views-a-formulare-1" aria-pressed="false">Chybná adresa</button></div><div id="variant-views-a-formulare-0">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-views-a-formulare-0-code',
            'code' => $examples->load('examples/views-and-forms/Routing.php.txt'),
        ],
        '<p class="case-result"><code>419</code>. Požadavek skončil ještě před vstupem do controlleru. Úprava pravidla pro e-mail by tu nepomohla.</p></div><div id="variant-views-a-formulare-1">',
        [
            'file' => 'SignupController.php',
            'id' => 'variant-views-a-formulare-1-code',
            'code' => $examples->load('examples/views-and-forms/SignupController.php.txt'),
        ],
        '<p class="case-result">S platným tokenem dostane adresu validátor. Controller pak vrátí <code>422</code> a chybu u pole <code>email</code>.</p></div></div>',
    ],
    'topic' => 'documentation.forms',
    'links' => [
        [
            $urls->path('documentation.forms'),
            'Formuláře, validace a CSRF v dokumentaci',
        ],
    ],
    'sections' => [
        'co-se-stane-pred-kontrolou-adresy' => [
            'title' => 'Co se stane před kontrolou adresy',
            'blocks' => [
                '<p>Při hledání chyby začínám stavovým kódem z odpovědi. Pro <code>GET /odber</code> volá router metodu <code>form()</code>, pro <code>POST /odber</code> metodu <code>check()</code>. Aplikace potřebuje zapnuté relace a podporu CSRF. Token se kontroluje při odeslání formuláře.</p>',
                [
                    'file' => 'Výřez z app/Config/Routing.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/csrf/Routing.php.txt'),
                ],
            ],
        ],
        'sablona' => [
            'title' => 'Šablona',
            'blocks' => [
                '<p>Metoda <code>form()</code> vrací <code>$this-&gt;views-&gt;render(\'signup.form\')</code>. V šabloně vygeneruje <code>url()</code> adresu pro odeslání a <code>csrfField()</code> skryté pole s tokenem.</p>',
                [
                    'file' => 'app/Views/signup/form.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/csrf/form.php.txt'),
                ],
            ],
        ],
        'kontrola-na-serveru' => [
            'title' => 'Kontrola na serveru',
            'blocks' => [
                '<p>Konstruktor <code>SignupController</code> přijímá <code>FormValidation</code>, <code>Responses</code> a <code>ViewRendererInterface</code>. Při chybě dostane klient stav <code>422</code> a seznam chyb. Při úspěchu vrátí metoda <code>valid</code> s hodnotou <code>true</code>. Adresa se zatím nikam neukládá.</p>',
                [
                    'file' => 'Metoda check() v SignupController.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/forms/od-routy-po-odpoved.txt'),
                ],
            ],
        ],
    ],
];
