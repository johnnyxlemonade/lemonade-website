<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Nahrávání souborů',
    'intro' => 'V katalogu může mít kniha obálku a přílohu v PDF. Z formuláře se obě položky odešlou stejně. Na serveru pro ně potřebuji rozdílná pravidla.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'profil-pro-pdf' => [
            'title' => 'Profil pro PDF',
            'blocks' => [
                '<p>Do části <code>http</code> v <code>app/Config/Config.yaml</code> přidejte <code>Upload</code>. V souboru <code>app/Config/Upload.yaml</code> založte profil <code>publication</code>. Název profilu vybírá aplikace podle účelu souboru.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Upload.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">PHP šablona</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">V POST akci</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Upload.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/file-uploads/Upload.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'PHP šablona',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/file-uploads/profil-pro-pdf.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'V POST akci',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/file-uploads/profil-pro-pdf-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'pole-a-profil' => [
            'title' => 'Pole a profil',
            'blocks' => [
                '<p>Předejte controlleru službu <code>Lemonade\\Framework\\Upload\\UploadFactory</code>. První argument <code>upload()</code> je jméno pole ve formuláři, druhý vybírá pravidla pro přílohu. Formulář odesílá na stejnou adresu, na které se zobrazil. POST routu doplňte o kontrolu oprávnění a <a href="' . e($urls->path('documentation.csrf')) . '">CSRF</a>.</p>',
            ],
        ],
        'co-se-overuje' => [
            'title' => 'Co se ověřuje',
            'blocks' => [
                '<p>Když v prohlížeči vyberete PDF, <code>accept</code> vám pomůže s výběrem. Samotnou příponou se ale na serveru řídit nemůžu.</p><p>Lemonade zapisuje data rovnou do cílového adresáře pod pracovním názvem s příponou <code>.part</code>. Přitom počítá přijaté bajty. Soubor dostane konečné jméno až po kontrole velikosti, přípony a skutečného typu souboru (MIME). Limit <code>64MB</code> v ukázce odpovídá 64 × 1 024 × 1 024 bajtům.</p>',
            ],
        ],
        'kam-se-soubor-ulozil' => [
            'title' => 'Kam se soubor uložil',
            'blocks' => [
                '<p>Po úspěšném nahrání uložte k příloze hodnotu <code>storedRelativePath()</code>. Způsob stažení popisuje <a href="' . e($urls->path('documentation.private-storage')) . '">privátní úložiště</a>. Jestli poskytovatel omezuje velikost jednoho požadavku, můžete pro stejný profil použít <a href="' . e($urls->path('documentation.chunked-uploads')) . '">přenos po částech</a>.</p>',
            ],
        ],
        'prilohy-u-jednotlivych-kapitol' => [
            'title' => 'Přílohy u jednotlivých kapitol',
            'blocks' => [
                '<p>V jednom formuláři můžu mít PDF ke každé kapitole knihy. Název pole pak vypadá třeba takhle <code>chapters[42]</code>. V požadavku PSR-7 už jsou soubory uspořádané podle názvů polí, takže si z požadavku rovnou vezmu přílohu ke kapitole, kterou právě ukládám.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">Jedno pole</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Příloha kapitoly</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'Jedno pole',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/file-uploads/prilohy-u-jednotlivych-kapitol.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Příloha kapitoly',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/file-uploads/prilohy-u-jednotlivych-kapitol-2.txt'),
                ],
                '</div></div><p>Obě varianty použijí stejný profil. U nepovinné přílohy nejprve rozlište, zda ji autor vůbec vybral. Při opravě názvu kapitoly tak můžete původní PDF ponechat.</p>',
            ],
        ],
        'pripona-sedi-presto-soubor-neprosel' => [
            'title' => 'Přípona sedí, přesto soubor neprošel',
            'blocks' => [
                '<p>Když přejmenuju obrázek na <code>kniha.pdf</code>, formulář ho může klidně odeslat. Server zjistí typ souboru pomocí <code>fileinfo</code> a v <code>MimeTypeCatalog</code> ověří, že odpovídá příponě. Ještě se uplatní pravidla <code>UploadRiskPolicy</code>. Klíč <code>allowed_mime_types</code> profil nepodporuje.</p>',
            ],
        ],
    ],
];
