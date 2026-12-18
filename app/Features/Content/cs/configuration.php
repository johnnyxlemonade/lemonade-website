<?php

declare(strict_types=1);

return [
    'intro' => 'Web už běží na nové doméně. V menu vedou všechny odkazy správně, ale v ranním e-mailu se objeví původní adresa. V takové chvíli mě zajímá, odkud e-mail odešel. Příkaz spuštěný v noci neměl k dispozici adresu z prohlížeče.',
    'sections' => [
        'modules' => [
            'title' => 'Které nastavení se načte',
            'blocks' => [
                '<p>Konfiguraci potřebnou na webu i v konzoli zařadím mezi společné moduly. Sem patří třeba připojení k databázi. Seznam HTTP middleware mi naopak při nočním importu moc nepomůže, takže ho načtu jen pro web.</p>',
                '<p>Hodnoty z YAML a proměnných prostředí se převádějí do typovaných objektů. Pro sestavování absolutních odkazů nastavím <code>app.base_url</code> z <code>APP_BASE_URL</code>. Stejnou hodnotu musí dostat i proces, který odesílá e-mail.</p>',
            ],
        ],
        'process' => [
            'title' => 'Pod kterým uživatelem běží cron',
            'blocks' => [
                '<p>Příkaz si zkusím spustit pod stejným uživatelem, ze stejného adresáře a stejným PHP jako v cronu. Může se ukázat, že upravenou proměnnou dostal jen webový server. Mazání souborů s konfigurací by v tu chvíli nepomohlo.</p>',
                '<p>V produkci má HTTP i CLI vlastní cache konfigurace. Když se změní sledovaný soubor nebo hodnota použité proměnné, příslušná cache se při dalším spuštění obnoví. U workeru, který pořád běží, je potřeba počítat i s jeho restartem.</p>',
            ],
        ],
    ],
];
