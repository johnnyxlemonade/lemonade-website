<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Transakce a afterCommit',
    'intro' => 'Kniha už má nového vydavatele, ale zápis do historie změn selhal. Pokud mají oba záznamy vzniknout společně, provedu je přes stejné připojení v jedné transakci.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Database/Database.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'spolecne-pripojeni' => [
            'title' => 'Společné připojení',
            'blocks' => [
                '<p>Následující příklad předpokládá existující knihu. Služba <code>Database</code> předá do callbacku spojení. Když selže druhý zápis a výjimka projde ven, transakce se vrátí zpět.</p>',
                [
                    'file' => 'Změna vydavatele',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/transactions/spolecne-pripojeni.txt'),
                ],
            ],
        ],
        'co-ma-probehnout-az-po-zapisu' => [
            'title' => 'Co má proběhnout až po zápisu',
            'blocks' => [
                '<p>Uvnitř callbacku lze přes zachycenou službu <code>$database</code> naplánovat vymazání uloženého výpisu. Přidejte ji i <code>$cache</code> do <code>use</code>. Volání mimo řízenou transakci provede callback ihned.</p>',
                [
                    'file' => 'Uvnitř transakce',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/transactions/co-ma-probehnout-az-po-zapisu.txt'),
                ],
            ],
        ],
        'kdyz-cast-zmen-zustala-v-databazi' => [
            'title' => 'Když část změn zůstala v databázi',
            'blocks' => [
                '<p>Modely z kontejneru mohou sdílet ovladač s <code>Database</code>. Vlastní spojení vytvořené přes <code>DatabaseFactory::create()</code> do této transakce nepatří. Totéž platí pro externí operaci spuštěnou až po úspěšném commitu.</p>',
            ],
        ],
        'kdy-se-vrati-i-prvni-zmena' => [
            'title' => 'Kdy se vrátí i první změna',
            'blocks' => [
                '<p>Když historie odmítne nový řádek, chci vrátit i změnu vydavatele. Výjimku proto nechám projít ven z callbacku. Samotné <code>return false</code> je pro transakci běžná návratová hodnota.</p>',
                [
                    'file' => 'Výsledek modelu uvnitř transakce',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/transactions/kdy-se-vrati-i-prvni-zmena.txt'),
                ],
                '<p>Úspěšný návrat z <code>update()</code> sám nezaručuje, že se změnil jeden řádek. Příklad předpokládá existující knihu. Pokud potřebuji odlišit změnu od opakovaného uložení téhož názvu, sleduji také původní hodnotu.</p>',
            ],
        ],
        'kdy-uz-je-na-vraceni-zmen-pozde' => [
            'title' => 'Kdy už je na vrácení změn pozdě',
            'blocks' => [
                '<p><code>afterCommit()</code> počká na potvrzení vnější transakce řízené službou <code>Database</code>. Při jejím neúspěchu se naplánované funkce zahodí. Když ale až následné vymazání cache skončí výjimkou, nový název už je uložený. Opakuji proto práci s cache, nikoliv celý zápis historie.</p><p>Pokud otevřu transakci ručně na spojení a pak ji zkusím převzít přes <code>Database::transaction()</code>, služba takové použití odmítne. Pro zápis i následné úlohy používám v celém příkladu stejnou službu.</p>',
            ],
        ],
    ],
];
