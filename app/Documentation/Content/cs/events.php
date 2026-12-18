<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Události a listenery',
    'intro' => 'Po vystavení faktury se může odeslat potvrzení. Do třídy, která fakturu ukládá, kvůli tomu nemusím přidávat závislost na konkrétním způsobu doručení.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'registrace-listeneru' => [
            'title' => 'Registrace listeneru',
            'blocks' => [
                '<p>Do společné části manifestu přidejte <code>Events</code>. V příkladu má událost <code>InvoicePaid</code> konstruktor s identifikátorem faktury a listener má veřejnou metodu <code>__invoke(InvoicePaid $event)</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Events.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Vyvolání události</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Events.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/events/Events.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Vyvolání události',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/events/registrace-listeneru.txt'),
                ],
                '</div></div>',
            ],
        ],
        'ktere-listenery-se-zavolaji' => [
            'title' => 'Které listenery se zavolají',
            'blocks' => [
                '<p>Dispatcher zohlední třídu události, její předky i implementovaná rozhraní. Pořadí lze ovlivnit prioritou. Listener se vytváří v aktuálním kontextu, takže může využít stejné scoped služby jako zbytek požadavku.</p>',
            ],
        ],
        'kdy-poslat-potvrzeni' => [
            'title' => 'Kdy poslat potvrzení',
            'blocks' => [
                '<p>Kdyby potvrzení odešlo před dokončením transakce, mohl by zákazník dostat e-mail i při neúspěšném zápisu. Událost v takovém případě vyvolejte <a href="' . e($urls->path('documentation.transactions')) . '">po potvrzení transakce</a>. Pomalou část může listener předat <a href="' . e($urls->path('documentation.queues')) . '">frontě</a>.</p>',
            ],
        ],
        'co-predam-posluchaci' => [
            'title' => 'Co předám posluchači',
            'blocks' => [
                '<p>Do události o zaplacení faktury mi stačí zapsat její číslo. Posluchač pak nepotřebuje znát controller, ze kterého platba přišla. Stejnou událost můžu vyvolat při nočním párování plateb.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">InvoicePaid.php</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">SendInvoiceReceipt.php</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'InvoicePaid.php',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/events/InvoicePaid.php.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'SendInvoiceReceipt.php',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/events/SendInvoiceReceipt.php.txt'),
                ],
                '</div></div><p><code>Receipts</code> je tady služba aplikace. Posluchač je v nastavení uvedený jménem třídy a metody. Kontejner jej sestaví až při zpracování události v aktuálním požadavku, příkazu nebo úloze.</p>',
            ],
        ],
        'odeslani-po-potvrzeni-zmen' => [
            'title' => 'Odeslání po potvrzení změn',
            'blocks' => [
                '<p>Pokud se platba ukládá v transakci, předám dispatcheru událost až po potvrzení změny.</p>',
                [
                    'file' => 'Uvnitř transakce',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/events/odeslani-po-potvrzeni-zmen.txt'),
                ],
                '<p>Samotné <code>dispatch()</code> neodkládá práci do dalšího procesu. Pokud má zákazník dostat odpověď dřív, než se odešle e-mail, nechám posluchač zařadit zprávu do <a href="' . e($urls->path('documentation.queues')) . '">fronty</a>.</p>',
            ],
        ],
    ],
];
