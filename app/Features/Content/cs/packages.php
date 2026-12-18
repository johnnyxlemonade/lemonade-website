<?php

declare(strict_types=1);

return [
    'intro' => 'Představte si dva weby s publikacemi. Jeden řadí knihy podle edic, druhý podle autorů. Shodnou se na jediné věci. Bibliografická citace má na obou místech vypadat úplně stejně, včetně interpunkce.',
    'sections' => [
        'boundary' => [
            'title' => 'Kam až má balíček sahat',
            'blocks' => [
                '<p>Do balíčku bych dal formátování citace a její šablonu. Výběr knih, adresy a navigaci bych nechal na jednotlivých webech. Kvůli změně pořadí autorů v citaci pak nemusím vydávat novou verzi celého katalogu.</p>',
                [
                    'file' => 'Vykreslení citace',
                    'id' => 'citation-view',
                    'source' => 'pages/features/citation-view.txt',
                ],
                '<p>Část před <code>::</code> říká, ve kterém prostoru šablon se má <code>citation</code> hledat. Na stejném webu tak může existovat i další šablona se stejným krátkým názvem.</p>',
            ],
        ],
        'provider' => [
            'title' => 'Jak se o balíčku dozví aplikace',
            'blocks' => [
                '<p>Composer se postará o instalaci a načítání tříd. Provider balíčku zaregistruje služby a připojí šablony. Pokud k tomu potřebuje jiný provider, uvede ho v <code>requires()</code>. Framework před registrací zkontroluje závislosti a podle nich providery seřadí.</p>',
                '<p>Podobně můžu přibalit překlady, migrace nebo příkaz konzole. U citace mi pro začátek stačí pár testů nad výsledným zápisem. Každý web si pak může novou verzi nasadit ve vlastním termínu.</p>',
            ],
        ],
    ],
];
