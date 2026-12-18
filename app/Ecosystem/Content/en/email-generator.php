<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Email Generator',
    'intro' => 'Translated HTML emails with responsive columns and Outlook support. Use one template on the web and in console commands.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/email-generator',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'potvrzeni-objednavky' => [
            'title' => 'Order confirmation',
            'blocks' => [
                '<p><code>create()</code> creates a document for a language. The <code>preheader</code> may appear in inbox previews. <code>title</code> sets the HTML document title. Set the email subject separately when composing the message.</p>',
                [
                    'file' => 'Message body',
                    'id' => 'sample0-1',
                    'code' => $examples->load('ecosystem/email-generator/potvrzeni-objednavky-2.txt'),
                ],
                '<p>Each change returns a new document. Keep the common opening and build two different endings from it. Save the result of standalone calls.</p>',
            ],
        ],
        'komponenty-a-spolecne-casti' => [
            'title' => 'Components and shared sections',
            'blocks' => [
                '<p>Use <code>Table</code> for order items and <code>KeyValue</code> for name-value pairs. Add images, lists, button groups, quotes, signatures or addresses. <code>Columns</code> splits a section into responsive columns.</p><p>Combine recurring elements such as a signature and contact details with <code>CompositionInterface</code> and reuse them across messages. See the <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/docs/api.md">API reference</a> for component options.</p>',
            ],
        ],
        'preklady-a-formatovani' => [
            'title' => 'Translations and formatting',
            'blocks' => [
                '<p><code>RichText</code> and <code>TextRun</code> can emphasize an order number or insert a link within a sentence. Use absolute HTTP or HTTPS URLs.</p><p><code>Translation</code> holds the translation key and replacements. Rendering uses the message’s language without changing the application locale.</p>',
            ],
        ],
        'html-a-odeslani' => [
            'title' => 'HTML and delivery',
            'blocks' => [
                '<p><code>render()</code> produces table-based HTML with inline styles and Outlook fallbacks. Appearance varies by email client.</p><p><code>AttachmentList</code> lists attachment details in the body. The application attaches the files when composing the MIME message and sets the recipient, subject and delivery method.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/email-generator/instalace.txt'),
                ],
                '<p>In <code>app/Config/Providers.yaml</code> add <code>Lemonade\\EmailGenerator\\EmailServiceProvider</code>. For HTTP and console use, list <code>Providers</code> under <code>shared</code> in <code>Config.yaml</code>. If selecting providers manually keep <code>LocalizationServiceProvider</code> enabled too.</p><p>In the package repository run <code>composer examples</code> to generate <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/examples/README.md">sample messages</a> under <code>examples/html/</code>.</p>',
            ],
        ],
    ],
];
