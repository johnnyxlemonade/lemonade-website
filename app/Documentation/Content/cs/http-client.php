<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'HTTP klient',
    'intro' => 'Při importu katalogu potřebuji sestavit požadavek, odeslat ho a rozhodnout, zda mám zpracovat odpověď. Výběr transportu nechávám na konfiguraci aplikace.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'volba-implementace' => [
            'title' => 'Volba implementace',
            'blocks' => [
                '<p>Nainstalujte vybraného klienta a v provideru připojte jeho implementaci <code>Psr\\Http\\Client\\ClientInterface</code>. Framework nabízí integrace pro Guzzle, Symfony HTTP Client a PHP-HTTP cURL. Pro import z konzole dejte <code>HttpClient</code> do sdílené nebo CLI části manifestu.</p>',
                [
                    'file' => 'HttpClient.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/http-client/HttpClient.yaml.txt'),
                ],
            ],
        ],
        'odpoved-vzdalene-sluzby' => [
            'title' => 'Odpověď vzdálené služby',
            'blocks' => [
                '<p>Ukázka pracuje s připraveným požadavkem PSR-7. Ještě před čtením dat kontroluje očekávaný stav katalogu.</p>',
                [
                    'file' => 'V importní službě',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/http-client/odpoved-vzdalene-sluzby.txt'),
                ],
            ],
        ],
        'jak-import-ukoncit' => [
            'title' => 'Jak import ukončit',
            'blocks' => [
                '<p>Chyba spojení, odpověď <code>503</code> a neplatný JSON jsou tři různé důvody neúspěchu. V logu je rozlišuji. Pro žádný z nich bych dosavadní katalog nenahradil prázdným seznamem.</p>',
            ],
        ],
        'katalog-vratil-prazdny-seznam' => [
            'title' => 'Katalog vrátil prázdný seznam',
            'blocks' => [
                '<p>Když import smaže knihy, které z dodaného seznamu zmizely, záleží i na tom, co přesně znamená prázdná odpověď. <code>200</code> s tělem <code>[]</code> může být platný výsledek. <code>200</code> s prázdným tělem v ukázce skončí výjimkou <code>JsonException</code>.</p><p>Pro tento import očekávám v kořeni JSON pole. Při převodu objektů na asociativní pole se ale prázdné <code>{}</code> a <code>[]</code> v PHP snadno zamění. Pokud na rozdílu záleží, použijte místo předchozího dekódování následující variantu.</p>',
                [
                    'file' => 'Kontrola před zápisem',
                    'id' => 'sample3-2',
                    'code' => $examples->load('documentation/http-client/katalog-vratil-prazdny-seznam.txt'),
                ],
                '<p>Jednotlivé knihy teď čtete jako objekty. Ještě před první změnou v databázi ověřte, že každý záznam má identifikátor. O tom, zda prázdný seznam opravdu smí vyřadit všechny knihy, musí rozhodnout aplikace.</p>',
            ],
        ],
    ],
];
