<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Základní validační pravidla',
    'intro' => 'U objednávky knihy bych nerad vysvětloval čtenáři, že jeho e-mail nemá správný formát, když ho vůbec nezadal. A u nepovinného odkazu přitom potřebuji, aby prázdné pole prošlo.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Ukázka · Odběr novinek',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Validation/ValidationFieldBuilder.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'povinna-a-nepovinna-pole' => [
            'title' => 'Povinná a nepovinná pole',
            'blocks' => [
                '<p>V controlleru mám přes konstruktor předanou službu <code>FormValidation</code>. Každé <code>field()</code> otevře další pole. V prvním argumentu používám jméno z formuláře, ve druhém text, který uvidí čtenář v chybové zprávě.</p>',
                [
                    'file' => 'Kontaktní údaje',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/validation-rules/povinna-a-nepovinna-pole.txt'),
                ],
                '<p><code>required()</code> odmítne chybějící hodnotu, <code>null</code>, prázdný řetězec i samotné mezery. Řetězec „0“ projde. Pravidla pro povinné hodnoty přijdou na řadu jako první. Při první chybě se kontrola daného pole zastaví a pokračuje se dalším polem.</p><p>Prázdný web se u <code>url()</code> přeskočí. Jakmile uživatel něco napíše, musí hodnota odpovídat adrese URL. Pro jednu e-mailovou adresu použijte <code>email()</code>, pro více adres <code>emails()</code>.</p>',
            ],
        ],
        'delka-a-format-textu' => [
            'title' => 'Délka a formát textu',
            'blocks' => [
                '<p>U názvu knihy řeším hlavně délku. U evidenčního kódu záleží i na tom, kde bude pomlčka a kolik číslic za ní následuje.</p>',
                [
                    'file' => 'Název a kód publikace',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/validation-rules/delka-a-format-textu.txt'),
                ],
                '<p><code>minLength()</code>, <code>maxLength()</code> a <code>exactLength()</code> pracují s délkou řetězce. Počáteční nuly v kódu chci zachovat. U jednoduchých interních značek se hodí <code>alpha()</code> nebo <code>alphaNumeric()</code>. Obě pravidla počítají jen s písmeny anglické abecedy, takže je nepoužívám na česká příjmení.</p>',
            ],
        ],
        'cisla-a-rozsahy' => [
            'title' => 'Čísla a rozsahy',
            'blocks' => [
                '<p>Počet výtisků se do formuláře zadává jako celé číslo. Samotné <code>integer()</code> ovšem připustí i nulu a záporné číslo. Pro jednu objednávku jsem zvolil rozsah od jednoho do deseti kusů včetně.</p>',
                [
                    'file' => 'Počet výtisků',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/validation-rules/cisla-a-rozsahy.txt'),
                ],
                '<dl class="field-types"><dt><code>integer()</code></dt><dd>Celé číslo, například 7 nebo -2.</dd><dt><code>numeric()</code></dt><dd>Přijme 12 i 12.50. Desetinným oddělovačem je tečka.</dd><dt><code>decimal()</code></dt><dd>Vyžaduje číslice před desetinnou tečkou i za ní. Hodnota 12 neprojde, 12.00 ano.</dd><dt><code>isNatural()</code></dt><dd>Pouze číslice, včetně nuly. Varianta isNaturalNoZero() odmítne řetězec „0“.</dd><dt><code>greaterThan()</code></dt><dd>Dolní hranice se nezapočítá. Pro horní hranici platí totéž u lessThan().</dd></dl><p>Při běžném odeslání formuláře dostanu i po úspěšném ověření stále řetězec. Na celé číslo ho převádím až tehdy, když vím, že kontrolou prošel.</p>',
            ],
        ],
        'povolene-hodnoty' => [
            'title' => 'Povolené hodnoty',
            'blocks' => [
                '<p>Redaktor má v nabídce jen koncept a zveřejněný článek. Stejné dvě možnosti kontroluji i na serveru. Z prohlížeče totiž může přijít i hodnota, kterou jsem do nabídky nedal.</p>',
                [
                    'file' => 'Stav článku',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/validation-rules/povolene-hodnoty.txt'),
                ],
                '<p><code>inList()</code> porovnává odeslané hodnoty voleb. Popisky „Koncept“ a „Zveřejněno“ můžu přeložit, aniž bych sahal do pravidel.</p>',
            ],
        ],
        'porovnani-dvou-poli' => [
            'title' => 'Porovnání dvou polí',
            'blocks' => [
                '<p>Při změně kontaktní adresy chci mít jistotu, že uživatel nezadal znovu tu původní a že se při opakovaném zadání nepřeklepl. Původní adresu přidám z účtu načteného na serveru.</p>',
                [
                    'file' => 'Změna e-mailu',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/validation-rules/porovnani-dvou-poli.txt'),
                ],
                '<p><code>matches()</code> vyžaduje shodu, <code>differs()</code> rozdíl. Argumentem je název druhého pole. Pravidla porovnávají řetězce, takže záleží i na velikosti písmen. U <a href="' . e($urls->path('documentation.passwords')) . '">nového hesla</a> lze podobně spojit <code>password()</code> a <code>matches()</code>.</p>',
            ],
        ],
        'datum-cas-a-dalsi-formaty' => [
            'title' => 'Datum, čas a další formáty',
            'blocks' => [
                '<p>Pro datum a čas jsou k dispozici <code>date()</code> a <code>hour()</code>. Pro kontrolu IP adresy slouží <code>ip()</code>, pro UUID <code>validUuid()</code> a pro barvu v šestnáctkovém zápisu <code>hexColor()</code>. Pokud hodnota může chybět, nechám pravidlo pro formát samotné.</p>',
                [
                    'file' => 'Čas začátku',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/validation-rules/datum-cas-a-dalsi-formaty.txt'),
                ],
            ],
        ],
        'jedinecnost-pri-editaci' => [
            'title' => 'Jedinečnost při editaci',
            'blocks' => [
                '<p>Při založení článku ověřím pomocí <code>isUnique("articles.slug")</code>, že jeho adresa ještě není obsazená. Při editaci je ovšem obsazená skoro vždycky. Patří článku, který právě opravuji.</p>',
                [
                    'file' => 'Vyřazení aktuálního článku z kontroly',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/validation-rules/jedinecnost-pri-editaci.txt'),
                ],
                '<p>ID přebírám z článku, který smí redaktor upravit. V tabulce ponechávám i unikátní index. Mezi kontrolou formuláře a zápisem totiž může stejnou adresu uložit někdo jiný.</p>',
            ],
        ],
        'co-vrati-validator' => [
            'title' => 'Co vrátí validátor',
            'blocks' => [
                '<p>Před čtením hodnot kontroluji <code>isValid()</code>. Pole <code>validated()</code> obsahuje hodnoty polí ze schématu i při chybě. Úspěch z něj samotného nepoznám.</p>',
                [
                    'file' => 'Zpracování počtu výtisků',
                    'id' => 'sample7-1',
                    'code' => $examples->load('documentation/validation-rules/co-vrati-validator.txt'),
                ],
                '<p>Když má být údaj povinný jen za určitých okolností, použiji <a href="' . e($urls->path('documentation.conditional-validation')) . '">podmíněnou validaci</a>. Pokud potřebuji jinou kontrolu formátu, můžu si <a href="' . e($urls->path('documentation.custom-rules')) . '">napsat vlastní pravidlo</a>.</p>',
            ],
        ],
    ],
];
