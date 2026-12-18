<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Fronty úloh',
    'intro' => 'Když ladím rozesílku, vyhovuje mi okamžité zpracování přímo v aplikaci. V provozu má redaktor po vydání článku pokračovat v práci, zatímco e-maily odešle worker.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'zprava-a-jeji-obsluha' => [
            'title' => 'Zpráva a její obsluha',
            'blocks' => [
                '<p>Do zprávy předávám identifikátor faktury. Obsluha si pak potřebné podklady vyhledá ve vlastním kontextu. Při použití tříd pro obsluhu vyřeší jejich závislosti kontejner.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">SendInvoice.php</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Odeslání</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">Obsluha v SendInvoiceHandler</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'SendInvoice.php',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/queues/SendInvoice.php.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Odeslání',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/queues/zprava-a-jeji-obsluha.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'Obsluha v SendInvoiceHandler',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/queues/zprava-a-jeji-obsluha-2.txt'),
                ],
                '</div></div><p>Proměnná <code>$queue</code> je služba <code>QueueBusInterface</code>. Ve výchozím synchronním režimu zaregistrujte obsluhu přes <code>addHandler()</code> nebo v konfiguraci. I při okamžitém spuštění vznikne vlastní kontext úlohy.</p>',
            ],
        ],
        'prechod-na-databazi' => [
            'title' => 'Přechod na databázi',
            'blocks' => [
                '<p>Do <code>shared</code> zařaďte <code>Queue</code> a nakonfigurujte společné připojení k databázi. Zajistěte stálý aplikační klíč <code>app.secret</code> a <a href="' . e($urls->path('documentation.messages')) . '">registraci kodeku</a>. Při prvním nasazení vytvořte tabulky příkazem <code>vendor/bin/lemonade queue:install</code>.</p>',
                [
                    'file' => 'Queue.yaml',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/queues/Queue.yaml.txt'),
                ],
            ],
        ],
        'odlozene-zpracovani' => [
            'title' => 'Odložené zpracování',
            'blocks' => [
                '<p>Při výchozím databázovém transportu lze použít <code>dispatch(new SendInvoice($id), delaySeconds: 60)</code>. Po minutě je zpráva připravena k vyzvednutí. Skutečný čas odeslání závisí na tom, kdy ji převezme <a href="' . e($urls->path('documentation.workers')) . '">worker</a>.</p>',
            ],
        ],
        'faktury-cekaji-za-importem' => [
            'title' => 'Faktury čekají za importem',
            'blocks' => [
                '<p>V noci mi do fronty přibude několik tisíc knih. Zákazníkovi, který si mezitím koupí jednu z nich, chci poslat fakturu hned. Pro její odeslání proto vyhradím samostatnou frontu a spustím pro ni vlastní proces.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Odeslání do fronty invoices</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Worker pro faktury</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Odeslání do fronty invoices',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/queues/faktury-cekaji-za-importem.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Worker pro faktury',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/queues/faktury-cekaji-za-importem-2.txt'),
                ],
                '</div></div><p>Obě fronty mohou používat stejný databázový transport. Worker spuštěný jen pro <code>default</code> faktury z <code>invoices</code> nepřevezme.</p>',
            ],
        ],
        'je-faktura-uz-v-databazi' => [
            'title' => 'Je faktura už v databázi?',
            'blocks' => [
                '<p>Pokud fakturu teprve ukládáte v transakci, jiný proces ji ještě nemusí vidět. Odeslání zprávy můžete naplánovat přes <a href="' . e($urls->path('documentation.transactions')) . '">afterCommit()</a>. Zápis faktury a předání zprávy jsou pak dvě oddělené operace. Pro případ výpadku mezi nimi se hodí umět dohledat vystavené faktury, které na odeslání stále čekají.</p>',
            ],
        ],
    ],
];
