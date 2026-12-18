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
                '<p>Nejdřív se zkontroluje, jestli se PDF vejde do limitu profilu. Pro přenos se v kvótě rezervuje celá ohlášená velikost. Jednotlivé části pak Lemonade připisuje do jediného souboru <code>.part</code> v cílovém adresáři. Po poslední části už není co spojovat.</p>',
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
                '<p>Jakmile server potvrdí poslední část, zavolejte <code>complete($uploadId)</code>. Lemonade zkontroluje celý soubor stejně jako při běžném nahrání.</p><p>Na kartě Dokončení je <code>$saveAttachment</code> funkce vaší aplikace. Uloží cestu k PDF k dané publikaci a vrátí se až po potvrzení databázové transakce. Při chybě vyhodí výjimku, takže se <code>confirm()</code> nezavolá. Podle <code>$uploadId</code> pozná, že už příloha existuje, a při opakovaném požadavku ji nevytvoří podruhé. Pokud chcete rozpracovaný přenos zrušit, použijte <code>$chunks-&gt;abort($uploadId)</code>.</p>',
            ],
        ],
        'vychozi-limity' => [
            'title' => 'Výchozí limity',
            'blocks' => [
                '<p>Výchozí limity najdete v <code>ChunkUploadConfig</code>. V prohlížeči se řiďte hodnotou <code>chunkBytes()</code>. Úklid prošlých přenosů a opuštěných pracovních souborů naplánujte jako pravidelnou úlohu. Při nahrávání dalšího souboru se sám nespustí.</p><dl class="field-types"><dt><code>2 MiB</code></dt><dd>Největší povolená část.</dd><dt><code>3 600 s</code></dt><dd>Platnost přenosu.</dd><dt><code>128</code></dt><dd>Počet současně aktivních přenosů.</dd><dt><code>512 MiB</code></dt><dd>Společná rezervovaná kapacita.</dd><dt><code>1 024</code></dt><dd>Nejvyšší počet částí jednoho souboru.</dd></dl>',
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
                '<p>Ve dvou kartách mám otevřenou stejnou publikaci. Obě karty se pokusí pokračovat od čtvrtého MiB téhož přenosu. Než se druhá dostane na řadu, může už mít server uloženo 6 MiB. Stejnou část podruhé nepřipíše.</p><p>V takové chvíli si znovu zjistěte, kolik dat server potvrdil. Další části téhož souboru posílejte po jedné.</p>',
            ],
        ],
        'kdy-lze-dokonceni-zopakovat' => [
            'title' => 'Kdy lze dokončení zopakovat',
            'blocks' => [
                '<p>Co když se odpověď ztratí až ve chvíli, kdy už je všech 25 MiB na serveru? Kvůli tomu bych nerad posílal celé PDF znovu.</p><p>Dokud relace nevyprší, můžete po ověření oprávnění zopakovat <code>complete($uploadId)</code>. Po úspěšném dokončení dostanete zpátky původní výsledek. Než založíte přílohu, ověřte, jestli ji aplikace při prvním pokusu už neuložila.</p><p>Jiná situace nastane, když kontrola odmítne třeba obrázek v nepovoleném formátu. Tím relace končí a je potřeba vybrat jiný soubor.</p>',
            ],
        ],
    ],
];
