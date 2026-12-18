<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Zprávy v databázové frontě',
    'intro' => 'Ve chvíli, kdy se má faktura odeslat, může na serveru běžet jiná verze aplikace než při jejím vystavení. Proto má uložená zpráva vlastní jméno a verzi.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Queue/MessageCodecRegistry.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'prevod-zpravy-na-data' => [
            'title' => 'Převod zprávy na data',
            'blocks' => [
                '<p>Pro třídu <code>SendInvoice</code> z <a href="' . e($urls->path('documentation.queues')) . '">příkladu s frontou</a> stačí uložit číslo faktury. Kodek musí vrátit běžná data vhodná pro JSON a při načítání obnovit přesně registrovaný typ.</p>',
                [
                    'file' => 'app/Queue/SendInvoiceCodec.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/messages/SendInvoiceCodec.php.txt'),
                ],
            ],
        ],
        'registrace-v-provideru' => [
            'title' => 'Registrace v provideru',
            'blocks' => [
                '<p>S registrací kodeku čekám na <code>boot()</code>. V tu chvíli už všechny providery dokončily registraci služeb. Uveďte provider v konfiguraci webu i konzole. Samotná registrace handleru neříká, jak zprávu uložit.</p>',
                [
                    'file' => 'V metodě boot()',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/messages/registrace-v-provideru.txt'),
                ],
            ],
        ],
        'pred-zmenou-formatu' => [
            'title' => 'Před změnou formátu',
            'blocks' => [
                '<p>Databázový transport ověřuje integritu zprávy pomocí HMAC. Registr kontroluje shodu verze ještě před voláním <code>decode()</code>. Pokud pouze zvýšíte číslo verze, stará zpráva se k novému kodeku nedostane. Nechte ji nejprve zpracovat nebo při přechodu zachovejte starý typ a novému přidělte samostatnou třídu i alias.</p>',
            ],
        ],
        'zkouska-kodeku-bez-workeru' => [
            'title' => 'Zkouška kodeku bez workeru',
            'blocks' => [
                '<p>Před nasazením si nechám sestavit přesně to, co registr předá transportu. Následující příklad předpokládá stejnou registraci jako výše. Do <code>$registry</code> předejte <code>MessageCodecRegistry</code> z kontejneru.</p>',
                [
                    'file' => 'Převod tam a zpět',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/messages/zkouska-kodeku-bez-workeru.txt'),
                ],
                '<p>Zkuste ještě před voláním <code>decode()</code> nahradit číslo <code>42</code> v <code>payload</code> řetězcem <code>"42"</code>. Kodek z příkladu takovou hodnotu odmítne a registr předá chybu jako <code>InvalidQueuePayloadException</code>. Tím si ověříte převod zprávy i bez databáze. Podpis uložených dat ověřuje až transport.</p>',
            ],
        ],
    ],
];
