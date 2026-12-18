<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Image',
    'intro' => 'Obálku knihy nahrávám do katalogu jen jednou. Ve výpisu zobrazím malý náhled a po kliknutí na něj si čtenář může otevřít obálku v původní velikosti.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-image',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'nahled-a-original' => [
            'title' => 'Náhled a originál',
            'blocks' => [
                '<p>Řekněme, že obálka má v administraci ID <code>123</code>. Pro náhled ve výpisu jsem si zaregistroval variantu <code>card</code>. Obě adresy si pak v šabloně sestavím ze stejného ID.</p>',
                [
                    'file' => 'ImageUrlGenerator',
                    'id' => 'thumb',
                    'code' => $examples->load('ecosystem/admin-image/nahled-a-original.txt'),
                ],
                '<p>Do <code>src</code> obrázku dám <code>$thumbnail</code> (<code>/api/image/card/123</code>) a do <code>href</code> odkazu <code>$original</code> (<code>/api/image/original/123</code>). Na konci obou adres je ID souboru. Musí to být kladné celé číslo. Název modulu do adresy nepatří.</p>',
            ],
        ],
        'registrace-variant' => [
            'title' => 'Registrace variant',
            'blocks' => [
                '<p>Administrace používá vlastní varianty <code>admin-datagrid</code>, <code>admin-thumb</code> a <code>admin-preview</code>. Pro web si do <code>ImageVariantRegistry</code> přidám zmíněnou variantu <code>card</code>. Na obálku mám na kartě vyhrazených 320 × 180 px. Náhled chci ve formátu WebP, s kvalitou 82 a bílým pozadím.</p>',
                [
                    'file' => 'Definice varianty card',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/admin-image/registrace-variant.txt'),
                ],
                '<p>Zrovna u knížek bych si dal pozor na ořez. V ukázce jsem vynechal parametr <code>mode</code>, takže se použije <code>CenterCover</code>. U obálky na výšku tak můžu přijít třeba o název knihy. Pokud chci v náhledu celou obálku, přidám mezi importy <code>use Lemonade\\Framework\\Image\\Value\\ImageVariantMode;</code> a do konstruktoru <code>ImageVariantDefinition</code> předám <code>mode: ImageVariantMode::Contain</code>.</p>'
                . '<p>Každý název můžu zaregistrovat jen jednou. Pro neznámou variantu, neplatné ID nebo nedostupný originál vrátí endpoint <code>404</code>.</p>',
            ],
        ],
        'ulozeni-souboru-a-http-cache' => [
            'title' => 'Uložení souborů a HTTP cache',
            'blocks' => [
                '<p>Když stěhuju katalog na jiný server, originály obálek beru s sebou. Náhledy klidně nechám na starém serveru. Samotné volání <code>url()</code> jen sestaví adresu. Teprve až si prohlížeč o náhled řekne, Lemonade ho vytvoří a uloží do <code>storage/cache/images</code>. Při dalším požadavku už může použít uložený soubor.</p>'
                . '<p>Admin Platform má u každého souboru v <code>system_file.storage_path</code> uloženou cestu relativní k adresáři <code>storage/uploads</code>. O tom, jestli může aplikace obrázek vydat, rozhoduje implementace <code>ImageAssetResolverInterface</code>. Originály i náhledy můžou zůstat mimo veřejnou část webu.</p>'
                . '<p>Co když se čtenář vrátí do katalogu a náhled už má v prohlížeči? Prohlížeč může v hlavičce <code>If-None-Match</code> poslat hodnotu <code>ETag</code> z minulé odpovědi. Pokud se shoduje, server vrátí <code>304</code> a obrázek znovu neposílá. Když v požadavku přijde i <code>If-Modified-Since</code>, přednost má <code>If-None-Match</code>.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/admin-image/instalace.txt'),
                ],
                '<p>V aplikaci zaregistrujte <code>Lemonade\\Image\\ImagePackageServiceProvider</code>. Rozhraní <code>ImageAssetResolverInterface</code> v DI kontejneru napojte na službu, která podle ID dohledá originál a ověří, jestli ho může zpřístupnit. <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> k tomu používá tabulku <code>system_file</code>.</p>',
            ],
        ],
    ],
];
