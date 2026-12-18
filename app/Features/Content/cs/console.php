<?php

declare(strict_types=1);

return [
    'intro' => 'Když se v noci nepodaří načíst nový katalog, chci si ráno pustit stejný import nad stejným souborem. Ideálně jen změním cestu k souboru a uvidím, u kterého záznamu se zpracování zastavilo.',
    'sections' => [
        'command' => [
            'title' => 'Co patří do příkazu',
            'blocks' => [
                '<p>Načtení argumentů, výpis průběhu a návratový kód nechám na příkazu. Samotné zpracování knih svěřím službě, kterou můžu zavolat i z administrace. Změnu pravidel pro párování knih pak řeším na jediném místě.</p>',
                '<p>Vlastní příkazy se registrují vedle příkazů frameworku. Přehled těch dostupných v dané instalaci vypíše <code>vendor/bin/lemonade list</code>. S těmito třemi se můžete potkat při běžné údržbě.</p>',
                '<dl class="feature-list"><dt>database:migrate:status</dt><dd>Přehled databázových migrací</dd><dt>queue:work</dt><dd>Zpracování úloh z fronty</dd><dt>upload:chunks:cleanup</dt><dd>Úklid nedokončených přenosů po vypršení platnosti</dd></dl>',
            ],
        ],
        'schedule' => [
            'title' => 'Když se dvě spuštění potkají',
            'blocks' => [
                '<p>Cronu stačí říct, kdy má příkaz spustit. Když import trvá dvanáct minut a další start je naplánovaný za deset, mohou oba procesy chvíli pracovat se stejnými daty. U takové úlohy v aplikaci ošetřím souběh a zápis navrhnu tak, aby šel bezpečně opakovat.</p>',
                '<p>Do výstupu mi stačí počet přečtených, uložených a vynechaných záznamů. Když se soubor nepodaří otevřít, čekám chybový výstup a nenulový návratový kód. Prázdný soubor a soubor, který se nepodařilo přečíst, vyžadují každý jiný zásah.</p>',
            ],
        ],
    ],
];
