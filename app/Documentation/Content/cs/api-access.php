<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Přístup k API',
    'intro' => 'Oprávnění k jedné operaci a důvěra v původ volání jsou dvě samostatné otázky. Platí to i pro interní službu se širokým přístupem k datům.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/api-flow.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'chranena-operace' => [
            'title' => 'Chráněná operace',
            'blocks' => [
                '<p>Při registraci nastavte <code>ApiAccess::Protected</code> a v metadatech požadované rozsahy. Příklad předpokládá existující controller a registr endpointů.</p>',
                [
                    'file' => 'V metodě register()',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/api-access/chranena-operace.txt'),
                ],
            ],
        ],
        'vyber-rezimu' => [
            'title' => 'Výběr režimu',
            'blocks' => [
                '<p>Příslušný režim určuje, jaké údaje musí být dostupné při vyhodnocení požadavku.</p><dl class="field-types"><dt><code>public</code></dt><dd>Přístup bez Bearer tokenu.</dd><dt><code>protected</code></dt><dd>Vyžaduje ověřenou identitu a předepsaná oprávnění.</dd><dt><code>debug_only</code></dt><dd>Dostupnost závisí také na nastavení ladění.</dd><dt><code>internal_only</code></dt><dd>Vyžaduje výslovně interní identitu a příslušná oprávnění.</dd></dl>',
            ],
        ],
        'interni-volani' => [
            'title' => 'Interní volání',
            'blocks' => [
                '<p>Vestavěný autentizátor statických tokenů vytváří externí identitu. Samotné přidání <code>api:admin</code> ji nezmění na interní. K tomuto účelu může aplikace dodat přes provider vlastní implementaci <code>ApiAuthenticatorInterface</code>, která po ověření pověření rozhodne o důvěře v identitu.</p>',
            ],
        ],
        'stejna-adresa-ruzne-pristupy' => [
            'title' => 'Stejná adresa, různé přístupy',
            'blocks' => [
                '<p>Při ověřování přístupu mě zajímá i klient, který má platný token pro jinou část aplikace. Pro uvedený endpoint si proto připravím dva tokeny. První může jen číst katalog, druhý má i <code>api:admin</code>.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/api-access/stejna-adresa-ruzne-pristupy.txt'),
                ],
                '<p>V prvním případě chybí ověření klienta. Ve druhém už aplikace klienta zná, ale chybí mu požadované oprávnění. Teprve třetí volání má dojít až do akce. Kdybych zkusil jen první a poslední variantu, vůbec bych nepoznal, že někdo při úpravě endpointu vynechal <code>scopes</code>.</p>',
            ],
        ],
    ],
];
