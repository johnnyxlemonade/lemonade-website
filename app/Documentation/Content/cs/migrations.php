<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Databáze a migrace',
    'intro' => 'U provozované aplikace potřebuji ze stejné verze kódu zjistit, co je už v databázi a co se teprve provede. K tomu slouží identifikátory migrací.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/database.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'cteni-z-databaze' => [
            'title' => 'Čtení z databáze',
            'blocks' => [
                '<p>Připojení k databázi určuje <code>Database.yaml</code>. V dotazu zastupuje <code>:id</code> hodnotu z druhého argumentu <code>select()</code>. Pokud dotaz nevrátí žádný řádek, výsledkem metody <code>title()</code> je <code>null</code>.</p>',
                [
                    'file' => 'Metoda repozitáře',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/migrations/cteni-z-databaze.txt'),
                ],
            ],
        ],
        'zmeny-schematu' => [
            'title' => 'Změny schématu',
            'blocks' => [
                '<p>Každá migrace implementuje <code>MigrationInterface</code> a má vlastní stálý identifikátor. Změny patří do metody <code>up()</code>. Po registraci v <code>MigrationRegistry</code> se migrace objeví ve výpisu stavu.</p><p>První příkaz ukáže stav migrací, druhý provede ty zbývající. Úspěšně provedené migrace se evidují v tabulce <code>migrations</code>. Migrace jsou jednosměrné, proto před druhým příkazem ověřte cílovou databázi a zálohu.</p>',
                [
                    'file' => 'Kontrola stavu',
                    'id' => 'sample1-2',
                    'code' => $examples->load('documentation/migrations/zmeny-schematu.txt'),
                ],
                [
                    'file' => 'Spuštění migrací',
                    'id' => 'sample1-3',
                    'code' => $examples->load('documentation/migrations/zmeny-schematu-2.txt'),
                ],
            ],
        ],
        'prvni-migrace' => [
            'title' => 'První migrace',
            'blocks' => [
                '<p>Ukázka předpokládá databázi bez tabulky <code>users</code>. Třídu zaregistrujte v provideru a provider přidejte do společného seznamu. Metoda <code>boot()</code> pouze připojí definici migrace. O samotném spuštění rozhodnete v konzoli.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">CreateUsersTable.php</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">Registrace v boot()</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'CreateUsersTable.php',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/migrations/CreateUsersTable.php.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'Registrace v boot()',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/migrations/prvni-migrace.txt'),
                ],
                '</div></div>',
            ],
        ],
        'co-znamena-unknown' => [
            'title' => 'Co znamená UNKNOWN',
            'blocks' => [
                '<p>Pokud příkaz nedokáže zjistit stav databáze, vypíše registrované migrace jako <code>UNKNOWN</code> a skončí chybou. Nejdřív ověřte <a href="' . e($urls->path('documentation.connections')) . '">připojení</a>. Úspěšný zápis se eviduje po návratu z <code>up()</code>. Při pádu uprostřed změny zkontrolujte skutečnou podobu tabulky před dalším spuštěním.</p>',
            ],
        ],
        'kdyz-migraci-pribyva' => [
            'title' => 'Když migrací přibývá',
            'blocks' => [
                '<p>První třídu obvykle přihlásím jménem. U celého balíčku mi stačí zaregistrovat adresář a odpovídající jmenný prostor. Následující kód patří do <code>boot()</code> provideru v <code>app/Providers</code>.</p>',
                [
                    'file' => 'Načtení tříd z adresáře',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/migrations/kdyz-migraci-pribyva.txt'),
                ],
                '<p>Tím se jen naplní registr. O pořadí rozhodují identifikátory migrací ve tvaru <code>YYYYMMDDHHMMSS_popis</code>. Stejnou třídu už nepřidávám jednotlivě.</p>',
            ],
        ],
        'jake-sql-se-provede' => [
            'title' => 'Jaké SQL se provede',
            'blocks' => [
                '<p>Před nasazením na jiný typ databáze si nechám sestavit všechny příkazy pro tabulku a její indexy. Proměnná <code>$schema</code> je instance <code>Schema</code> pro vybrané spojení.</p>',
                [
                    'file' => 'Náhled bez změny tabulky',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/migrations/jake-sql-se-provede.txt'),
                ],
                '<p>Pro samotné provedení patří stejná definice do <code>create()</code> v metodě <code>up()</code>. U existující tabulky slouží k náhledu <code>compileTable()</code> a ke změně <code>table()</code>. Zejména u SQLite nemusí mít změna sloupce stejnou podporu jako v MySQL.</p>',
            ],
        ],
        'kdyz-selze-druhy-prikaz' => [
            'title' => 'Když selže druhý příkaz',
            'blocks' => [
                '<p>Záznam v tabulce <code>migrations</code> vznikne až po úspěšném návratu z <code>up()</code>. Pokud první příkaz založil tabulku a druhý selhal na indexu, tabulka už může existovat. Před dalším spuštěním proto porovnám skutečné schéma s výpisem migrací. Runner sám změny nevrací zpět.</p>',
            ],
        ],
    ],
];
