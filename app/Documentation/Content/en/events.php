<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Events and listeners',
    'intro' => 'Issuing an invoice can trigger a confirmation without tying the class that saves it to a particular delivery method.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'registrace-listeneru' => [
            'title' => 'Registering a listener',
            'blocks' => [
                '<p>Add <code>Events</code> to the shared manifest section. Here <code>InvoicePaid</code> takes an invoice ID and the listener exposes <code>__invoke(InvoicePaid $event)</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Events.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Dispatching an event</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Events.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/events/Events.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Dispatching an event',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/events/registrace-listeneru.txt'),
                ],
                '</div></div>',
            ],
        ],
        'ktere-listenery-se-zavolaji' => [
            'title' => 'Which listeners run?',
            'blocks' => [
                '<p>The dispatcher considers the event class, parents and interfaces. Priority sets the order. Listeners resolve in the current scope and can share request services.</p>',
            ],
        ],
        'kdy-poslat-potvrzeni' => [
            'title' => 'When to send confirmation',
            'blocks' => [
                '<p>An email sent before commit could confirm a failed write. Dispatch the event <a href="' . e($urls->path('documentation.transactions')) . '">after the transaction commits</a>. The listener can hand slower work to a <a href="' . e($urls->path('documentation.queues')) . '">queue</a>.</p>',
            ],
        ],
        'co-predam-posluchaci' => [
            'title' => 'What the listener needs',
            'blocks' => [
                '<p>The invoice number is enough for a payment event. The listener knows nothing about the controller, so a nightly reconciliation can dispatch the same event.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">InvoicePaid.php</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">SendInvoiceReceipt.php</button></div><div id="files-3-1-file-0">',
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
                '</div></div><p><code>Receipts</code> is an application service. Configure the listener by class and method. The container creates it when handling the event in a request, command or job.</p>',
            ],
        ],
        'odeslani-po-potvrzeni-zmen' => [
            'title' => 'Dispatching after commit',
            'blocks' => [
                '<p>When saving a payment in a transaction, dispatch the event after commit.</p>',
                [
                    'file' => 'Inside the transaction',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/events/odeslani-po-potvrzeni-zmen.txt'),
                ],
                '<p><code>dispatch()</code> alone doesn’t move work to another process. To respond before sending email, have the listener put a message on the <a href="' . e($urls->path('documentation.queues')) . '">queue</a>.</p>',
            ],
        ],
    ],
];
