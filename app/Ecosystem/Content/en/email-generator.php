<?php

declare(strict_types=1);

use App\EmailDemo\EmailDemoBlock;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Email Generator',
    'intro' => 'I send an order confirmation as soon as a customer checks out. If they call to say they’ve accidentally deleted the email, I can resend it from the command line. I use the same template for both.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/email-generator',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'try-the-generator' => [
            'title' => 'Try the generator',
            'blocks' => [new EmailDemoBlock()],
        ],
        'potvrzeni-objednavky' => [
            'title' => 'Order confirmation',
            'blocks' => [
                '<p>I’m using <code>create()</code> to start an email in English. In their inbox, the customer might see “We received order 1208.” next to the subject line. That sentence comes from <code>preheader</code>. The <code>title</code> argument sets the title of the HTML document. I set the subject separately when I send the email.</p>',
                [
                    'file' => 'Message body',
                    'id' => 'sample0-1',
                    'code' => $examples->load('ecosystem/email-generator/potvrzeni-objednavky-2.txt'),
                ],
                '<p>What if the customer is picking up the order in person? The order number and the list of items stay the same. I’ll give them the shop address and opening hours in place of the tracking information.</p>'
                . '<p>I keep the part both emails share in a variable and build each version from there. Every edit returns a new document. If I call <code>$email->text($text);</code> on its own, the paragraph won’t appear in the original document. Outside a method chain I write <code>$email = $email->text($text);</code>.</p>',
            ],
        ],
        'komponenty-a-spolecne-casti' => [
            'title' => 'Components and shared sections',
            'blocks' => [
                '<p>I use <code>Table</code> for the items in the order. For shipping and payment details I usually just need a label and a value, such as “Payment method” and “Bank transfer”. That’s where I use <code>KeyValue</code>. With <code>Columns</code> I can put the billing and shipping addresses side by side in responsive columns.</p>'
                . '<p>I use the same signature and shop contact details when I reply to a warranty claim. I put them together in a class that implements <code>CompositionInterface</code> and use it in both emails.</p>'
                . '<p>The <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/docs/api.md">API reference</a> also covers images, lists, button groups, quotes and addresses.</p>',
            ],
        ],
        'preklady-a-formatovani' => [
            'title' => 'Translations and formatting',
            'blocks' => [
                '<p>I wrote the text in the example above in English. If I changed just the locale in <code>create()</code> to Czech, the heading would still read “Order 1208”.</p>'
                . '<p>For a template that needs to work in both languages, I use <code>Translation</code>. I pass it the translation key and any values to insert, in this case the order number. The generator looks up the translation when it renders the email. That lets me send a Czech confirmation and an English one from the same command without changing the application locale.</p>'
                . '<p>With <code>RichText</code> and <code>TextRun</code> I can make the order number bold or turn it into a link right in the middle of a sentence. Links need an absolute URL starting with <code>https://</code> or <code>http://</code>.</p>',
            ],
        ],
        'html-a-odeslani' => [
            'title' => 'HTML and delivery',
            'blocks' => [
                '<p>After <code>render()</code> returns, <code>$html</code> contains the email body. Email Generator uses tables for layout, writes styles inline and includes fallback markup for Outlook. I still check the result in the email clients my customers use.</p>'
                . '<p>There’s one easy mistake to make with a PDF invoice. I can list the filename in the email body with <code>AttachmentList</code> and still forget to attach the PDF itself. I add the file when I build the MIME message. The application also sets the recipient and subject and handles delivery.</p>',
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
                '<p>Add <code>Lemonade\\EmailGenerator\\EmailServiceProvider</code> to <code>app/Config/Providers.yaml</code>. To use the same template on the web and from the command line, list <code>Providers</code> under <code>shared</code> in <code>app/Config/Config.yaml</code>. If you select providers individually, include <code>LocalizationServiceProvider</code> as well.</p>'
                . '<p>Run <code>composer examples</code> in the package repository to generate the <a href="https://github.com/johnnyxlemonade/email-generator/blob/main/examples/README.md">sample emails</a>. You’ll find the HTML files in <code>examples/html/</code>.</p>',
            ],
        ],
    ],
];
