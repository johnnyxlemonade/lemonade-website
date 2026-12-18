<?php

declare(strict_types=1);

return [
    'intro' => 'V seznamu knih přibude filtr podle roku vydání. V aplikaci je hotový za chvíli. Člověk, který na druhé straně píše import, ale pořád potřebuje vědět, jak se parametr jmenuje, jestli je povinný a co dostane, když místo roku pošle text.',
    'sections' => [
        'contract' => [
            'title' => 'Jeden popis pro čtenáře i nástroje',
            'blocks' => [
                '<p>Parametr popíšu u endpointu včetně toho, co má klient čekat v odpovědi. Aplikační i systémové endpointy se registrují ve společném registru. Z těchto údajů vzniká specifikace OpenAPI 3.1 a její čitelná HTML podoba.</p>',
                '<dl class="feature-list"><dt>GET /api/framework/health</dt><dd>Ověření dostupnosti aplikace</dd><dt>GET /api/framework/openapi.json</dt><dd>Specifikace pro další nástroje</dd><dt>GET /api/framework/docs</dt><dd>Dokumentace pro vývojáře</dd></dl>',
                '<p>Tohle jsou adresy systémových endpointů při jejich zapnutí. Kontrolu dostupnosti jde povolit samostatně. Dokumentace je ve výchozím nastavení chráněná, takže funkční kontrola dostupnosti ještě neznamená, že si kdokoli může stáhnout popis celého API.</p>',
            ],
        ],
        'client' => [
            'title' => 'Co si ověřím z klienta',
            'blocks' => [
                '<p>U chráněné operace určím potřebná oprávnění pro Bearer token. Pro čtení knih a změnu ceny obvykle chci různá práva. Zkusím proto požadavek i s tokenem, který smí jen číst.</p>',
                '<p>Nakonec pošlu ten chybný rok. Odpověď ve formátu Problem Details porovnám s tím, co jsem u endpointu slíbil. Změnu kontroly v PHP totiž samotný popis parametru nepozná.</p>',
            ],
        ],
    ],
];
