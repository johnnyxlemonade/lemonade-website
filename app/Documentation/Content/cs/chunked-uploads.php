<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Nahrávání po částech',
    'intro' => 'PDF má 25 MiB a spojení se přerušilo po 14 MiB. Odkud pokračovat? V tu chvíli mě zajímá, kolik dat už má uložených server. Prohlížeč mohl poslední část odeslat, aniž se k němu vrátilo potvrzení.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'zahajeni-prenosu' => [
            'title' => 'Zahájení přenosu',
            'blocks' => [
                '<p>Použijte <a href="' . e($urls->path('documentation.file-uploads')) . '">profil publication</a> a službu <code>Lemonade\\Framework\\Upload\\Chunk\\ChunkUploadService</code>. Vlastní routy, kontrolu oprávnění a vazbu na přihlášeného uživatele zajišťuje aplikace. V ukázce představuje <code>$ownerId</code> identifikátor uživatele z ověřené relace.</p>',
                [
                    'file' => 'Vytvoření přenosu',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/chunked-uploads/zahajeni-prenosu.txt'),
                ],
                '<p>Před prvním zápisem se rezervuje deklarovaná velikost. Soubor, který se nevejde do profilu, služba odmítne ještě před vytvořením dočasných dat.</p>',
            ],
        ],
        'zapis-dalsi-casti' => [
            'title' => 'Zápis další části',
            'blocks' => [
                '<p>Při každé další operaci ověřte vlastníka a právo k cílovému záznamu. V těle požadavku přicházejí data jedné části. Parametr <code>$offset</code> udává, od kterého bajtu má zápis pokračovat. Než ho předáte službě, ověřte, že jde o nezáporné celé číslo.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Kontrola vlastníka</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Příjem dat</button><button type="button" aria-controls="files-1-1-file-2" aria-pressed="false">Dokončení</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Kontrola vlastníka',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/chunked-uploads/zapis-dalsi-casti.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Příjem dat',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/chunked-uploads/zapis-dalsi-casti-2.txt'),
                ],
                '</div><div id="files-1-1-file-2">',
                [
                    'file' => 'Dokončení',
                    'id' => 'files-1-1-code-2',
                    'code' => $examples->load('documentation/chunked-uploads/zapis-dalsi-casti-3.txt'),
                ],
                '</div></div>',
            ],
        ],
        'odeslani-z-prohlizece' => [
            'title' => 'Odeslání z prohlížeče',
            'blocks' => [
                '<p>Funkce <code>sendPart</code> v příkladu představuje volání vašeho endpointu. Vrací JSON s potvrzenou pozicí a při neúspěchu musí vyvolat chybu. Každá část čeká na potvrzení předchozí.</p>',
                [
                    'file' => 'JavaScript',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/chunked-uploads/odeslani-z-prohlizece.txt'),
                ],
            ],
        ],
        'kdyz-se-ztrati-odpoved' => [
            'title' => 'Když se ztratí odpověď',
            'blocks' => [
                '<p>Po výpadku načtěte přes vlastní endpoint aktuální <code>$chunks-&gt;session($uploadId)-&gt;currentOffset</code> a pokračujte se stejným souborem. Server už mohl celou část přijmout, i když prohlížeč nedostal potvrzení. Při 14 MiB potvrzených dat začíná další část na pozici <code>14680064</code>. <a href="' . e($urls->path('features.upload')) . '#offset">Vyzkoušet přerušení přenosu</a>.</p>',
            ],
        ],
        'dokonceni-nebo-zruseni' => [
            'title' => 'Dokončení nebo zrušení',
            'blocks' => [
                '<p>Až se velikosti shodují, zavolejte <code>complete()</code>. Proběhne stejná kontrola jako při běžném uploadu. Úspěšné dokončení uzavře relaci, opakované volání už původní výsledek nevrátí. Pro zrušení rozpracovaného přenosu použijte <code>abort($uploadId)</code>.</p>',
            ],
        ],
        'vychozi-limity' => [
            'title' => 'Výchozí limity',
            'blocks' => [
                '<p>Hodnoty určuje <code>ChunkUploadConfig</code>. Klient má respektovat údaj z <code>chunkBytes()</code>. Pro pravidelný úklid prošlých přenosů je k dispozici příkaz konzole.</p><dl class="field-types"><dt><code>2 MiB</code></dt><dd>Největší povolená část.</dd><dt><code>3 600 s</code></dt><dd>Platnost přenosu.</dd><dt><code>128</code></dt><dd>Počet současně aktivních přenosů.</dd><dt><code>512 MiB</code></dt><dd>Společná rezervovaná kapacita.</dd><dt><code>1 024</code></dt><dd>Nejvyšší počet částí jednoho souboru.</dd></dl>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample5-2',
                    'code' => $examples->load('documentation/chunked-uploads/vychozi-limity.txt'),
                ],
            ],
        ],
        'dve-karty-jeden-prenos' => [
            'title' => 'Dvě karty, jeden přenos',
            'blocks' => [
                '<p>Obě karty mají potvrzené 4 MiB a obě odešlou další část. Zápisy pro jednu relaci se provedou postupně. První posune začátek další části na 6 MiB, druhá už s původním číslem neuspěje. Stejná data se tak na konec souboru nepřipíšou dvakrát.</p><p>Po takové chybě má smysl znovu přečíst pozici na serveru. Posílat části téhož souboru souběžně by u tohoto způsobu zápisu vedlo k dalším kolizím.</p>',
            ],
        ],
        'kdy-lze-dokonceni-zopakovat' => [
            'title' => 'Kdy lze dokončení zopakovat',
            'blocks' => [
                '<p>Pokud kontrola při <code>complete()</code> odhalí neplatný formát obrázku, relace končí. Autor musí vybrat jiný soubor. Při výpadku úložiště může rozpracovaný přenos zůstat k dispozici. Před opakováním proto zjistěte, zda už aplikace k danému přenosu eviduje hotovou přílohu a zda relace ještě existuje.</p>',
            ],
        ],
    ],
];
