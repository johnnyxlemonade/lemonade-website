<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Formuláře, validace a CSRF',
    'intro' => 'U formuláře pro odběr novinek stačí jediná adresa. I na ní je dobře vidět rozdíl mezi chybějícím tokenem, chybnou hodnotou pole a úspěšným odesláním.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Ukázka · Odběr novinek',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'validace-dat' => [
            'title' => 'Validace dat',
            'blocks' => [
                '<p>Pravidlo <code>required()</code> kontroluje, zda uživatel adresu vyplnil. Pravidlo <code>email()</code> ověřuje její formát. Pokud tělo požadavku není pole, dostane <code>FormValidation</code> prázdné pole a nahlásí chybějící adresu.</p>',
                [
                    'file' => 'Část controlleru',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/forms/validace-dat.txt'),
                ],
            ],
        ],
        'odeslani-formulare' => [
            'title' => 'Odeslání formuláře',
            'blocks' => [
                '<p>Pro <code>POST</code> na routě <code>contact.store</code> zapněte <code>CsrfMiddleware</code>. Volání <code>csrfField()</code> vloží do formuláře skryté pole s tokenem.</p>',
                [
                    'file' => 'PHP šablona',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/forms/odeslani-formulare.txt'),
                ],
                '<p>JavaScript může token odeslat v hlavičce <code>X-CSRF-Token</code>. Pokud token chybí nebo nesouhlasí, middleware vrátí stav <code>419</code> a controller se nespustí.</p>',
            ],
        ],
        'od-routy-po-odpoved' => [
            'title' => 'Od routy po odpověď',
            'blocks' => [
                '<p>V následujícím příkladu dostanou obě metody stejnou adresu <code>/odber</code>. GET vykreslí stránku, POST zpracuje její obsah. Prohlížeč obdrží JSON a v ukázce se adresa zatím nikam neukládá.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">Routing.php</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">form.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">check()</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'Routing.php',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/csrf/Routing.php.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'form.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/csrf/form.php.txt'),
                ],
                '</div><div id="files-2-1-file-2">',
                [
                    'file' => 'check()',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/forms/od-routy-po-odpoved.txt'),
                ],
                '</div></div>',
            ],
        ],
        'jak-cist-vysledek' => [
            'title' => 'Jak číst výsledek',
            'blocks' => [
                '<p>U odpovědi <code>419</code> se věnujte <a href="' . e($urls->path('documentation.csrf')) . '">tokenu a session</a>. Při <code>422</code> už validátor obdržel data, takže se podívejte na chyby polí. Při úspěchu předávejte další službě pouze hodnoty z <code>validated()</code>.</p>',
            ],
        ],
        'jeden-formular-dve-mista-zpracovani' => [
            'title' => 'Jeden formulář, dvě místa zpracování',
            'blocks' => [
                '<p>Adresu odběratele přijímám z webového formuláře i ze souboru. Kontrola e-mailu se v obou případech shoduje. Vytvořím si proto schéma, které mohu předat při každém volání validátoru.</p>',
                [
                    'file' => 'Stejné schéma pro více řádků',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/forms/jeden-formular-dve-mista-zpracovani.txt'),
                ],
                '<p>Když stavím pravidla přímo přes <code>FormValidation::field()</code>, volání <code>validate()</code> rozpracované schéma vyčistí. U importu proto předávám samostatné schéma výslovně. Pro kontrolu dalších polí navazují <a href="' . e($urls->path('documentation.validation-rules')) . '">základní pravidla</a>.</p>',
            ],
        ],
    ],
];
