<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Životnost služeb',
    'intro' => 'U klasického webu může chyba ve sdílení stavu zůstat dlouho skrytá. Ve workeru stačí spustit dvě úlohy pro různé příjemce hned po sobě.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-container.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'hranice-sdileni' => [
            'title' => 'Hranice sdílení',
            'blocks' => [
                '<p>Při výběru životnosti se ptám, kdy má být instance poprvé jiná. U rozpracovaného importu je tou hranicí obvykle jedna dávka.</p><dl class="field-types"><dt><code>singleton()</code></dt><dd>Po dobu existence kořenového kontejneru. Hodí se pro společnou konfiguraci.</dd><dt><code>scoped()</code></dt><dd>Jedna instance v rámci požadavku, příkazu nebo úlohy.</dd><dt><code>transient()</code></dt><dd>Každé vyžádání vytvoří nový objekt.</dd></dl>',
            ],
        ],
        'kontrola-v-jedne-uloze' => [
            'title' => 'Kontrola v jedné úloze',
            'blocks' => [
                '<p>V provideru zaregistrujte <code>ImportState</code> jako scoped. Uvnitř aktivního kontextu si pro kontrolu službu dvakrát vyžádejte.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Registrace</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Ověření ve stejném kontextu</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Registrace',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/service-lifetimes/kontrola-v-jedne-uloze.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Ověření ve stejném kontextu',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/service-lifetimes/kontrola-v-jedne-uloze-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'vlastni-kontext-ve-workeru' => [
            'title' => 'Vlastní kontext ve workeru',
            'blocks' => [
                '<p>Při běžném zpracování otevře kontext framework. Ve vlastním cyklu můžu jeho hranice určit přes <code>ScopeFactoryInterface</code>. Následující příklad předpokládá, že mám připravenou úlohu a objekt s údaji o konkrétním importu.</p>',
                [
                    'file' => 'Jedna dávka',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/service-lifetimes/vlastni-kontext-ve-workeru.txt'),
                ],
                '<p><code>bindScopedInstance()</code> zpřístupní objekt jen v tomto kontextu. <code>hasScopedBinding()</code> ověřuje místní vazbu. Po <code>close()</code> už přes daný kontejner další službu nezískáte. Vedle <code>Job</code> existují ještě <code>Request</code> a <code>Command</code>.</p>',
            ],
        ],
        'co-zmeni-spusteni-dalsi-ulohy' => [
            'title' => 'Co změní spuštění další úlohy',
            'blocks' => [
                '<p>Úloha má vlastní kontext i při synchronním zpracování uvnitř HTTP požadavku. Pokud potřebuje znát autora, předejte jeho identifikátor ve zprávě. Služba sdílená přes celý běh workeru by si neměla pamatovat uživatele z předchozí dávky.</p>',
            ],
        ],
        'dve-davky-ve-stejnem-procesu' => [
            'title' => 'Dvě dávky ve stejném procesu',
            'blocks' => [
                '<p>Samotným porovnáním dvou objektů uvnitř jedné úlohy nerozliším singleton od služby registrované přes <code>scoped()</code>. Potřebuji ještě druhou úlohu. V testu si proto oba objekty podržím až do porovnání.</p>',
                [
                    'file' => 'Dva samostatné kontexty',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/service-lifetimes/dve-davky-ve-stejnem-procesu.txt'),
                ],
                '<p>Při registraci třídy přes <code>transient()</code> se liší už dvě vyžádání v prvním průchodu. U <code>singleton()</code> naopak neprojde poslední porovnání. V běžném workeru si tyto objekty po uzavření kontextu neukládám.</p>',
            ],
        ],
    ],
];
