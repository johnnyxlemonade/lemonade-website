# Lemonade Framework — web v PHP

HTTP aplikace běží na balíčku `johnnyxlemonade/framework` 1.0.2. V adresáři `public/` jsou pouze veřejné soubory a vstupní skript. Obsah se vykresluje v PHP při požadavku. Aplikace nepoužívá databázi, Python ani server v Node.js.

## Spuštění v DDEV

Konfigurace používá PHP 8.4, Apache s PHP-FPM a kořen `public/`. Ve WSL otevřete kořen projektu a spusťte

```sh
ddev start
ddev composer install
ddev exec npm ci
ddev exec npm run build
ddev composer qa
ddev launch
```

Výchozí adresa je `https://lemonadeframework.ddev.site`. Lokální aplikační prostředí je v ignorovaném souboru `.env`; při změně názvu nebo domény projektu v něm aktualizujte také `APP_BASE_URL`. Konfigurace DDEV aplikační proměnné neduplikuje. Pro připojení k databázi není potřeba nic nastavovat.

## Jak se skládá stránka

V `app/Config/Pages.php` mají běžné stránky jeden identifikátor a dvě cesty. Kategorie, kapitoly, jejich identitu, pořadí a technické segmenty spravuje jediný `DocumentationRegistry`. Obdobně `FeatureRegistry` udržuje pořadí, společné slugy, související stránky a pojmenované routy 21 funkcí. Česká a anglická dokumentace se liší kořenem, za ním ale používají stejnou technickou cestu: `/dokumentace/core/lifecycle` a `/en/documentation/core/lifecycle`. Dokumentační URL nemají koncové lomítko. Při registraci v `Routing.php` dostane každá jazyková varianta vlastní jméno. Odkaz na překlad vytváří `SitePageUrls` přes `UrlGenerator` podle jména cílové routy.

Controller předá aktuální stránku a název šablony do `FrontendPageRenderer`. Ten sestaví navigaci, drobečkovou cestu a metadata. Pomocí `ViewRendererInterface::content()` vykreslí obsah a přes `render()` vrátí společný layout. HTML i JSON-LD využívají stejný `BreadcrumbTrail`. O chybové stránky se stará `WebsiteExceptionResolver`. Adresy `/test` a `/en/test` proto skutečně vracejí stav 404.

### Kam sáhnout při úpravě obsahu

| Co upravuji | Umístění |
| --- | --- |
| Nadpisy a popisy pro vyhledávače | `app/Language/{cs,en}/titles.php` a `descriptions.php` |
| Úvodní stránka a její překlad | `app/Views/pages/home.php` a `app/Language/{cs,en}/home.php` |
| Hlavička, patička a drobečková navigace | `app/Views/partials/` a `app/Frontend/SiteNavigation.php` |
| Kapitoly dokumentace | `app/Documentation/Content/{cs,en}/` |
| Anotace kategorií dokumentace | `app/Documentation/Content/{cs,en}/categories.php` |
| Funkce frameworku | `app/Features/Content/` a `app/Language/{cs,en}/feature_pages.php` |
| Ukázky | `app/Examples/Content/{cs,en}/` |
| Balíčky | `app/Ecosystem/Content/{cs,en}/` |
| Zdrojové kódy pro čtenáře | `app/Examples/Code/` |
| Výchozí nastavení komponenty Meta | `app/Config/Meta.yaml` |
| Metadata stránky | `app/Frontend/Meta/` |
| Mapa webu, manifest, robots.txt, humans.txt a llms.txt | `app/Discovery/` |

Při úpravě kapitoly o Query Builderu otevřete v obou jazycích `query-builder.php`. Text jednotlivých oddílů je přímo v souboru kapitoly. Cestu k ukázce najdete u volání `$examples->load()`. Shodné ukázky mají společný zdroj. Liší-li se třeba hlášení pro uživatele, může mít každá jazyková varianta vlastní soubor. Soubory s příponou `.txt` se načítají jako text a před výpisem se escapují. Odstavce článků obsahují důvěryhodné HTML ze zdrojového kódu.

Novou kategorii přidejte jednou do `DocumentationRegistry`, v obou souborech `categories.php` jí napište krátkou anotaci a doplňte lokalizovaný název kategorie v registru. Registr z jejího stabilního ID vytvoří pojmenované routy `cs.documentation.category.*` a `en.documentation.category.*`. Kategorie má vlastní stránku, ale nepatří do `ArticleCatalog` a nepočítá se mezi kapitoly. Hlavní přehled zobrazuje 14 kategorií, stránka kategorie potom jen její kapitoly. Oba výpisy používají stejný řádkový partial jako Ekosystém.

Novou kapitolu zařaďte do příslušné kategorie v `DocumentationRegistry` a vytvořte stejně pojmenovaný obsah v obou jazykových adresářích. Technický segment je společný pro oba jazyky. Doplňte její titulek a krátkou anotaci do `app/Language/{cs,en}/descriptions.php`. Pořadí registru určuje přehled, sidebar i předchozí a následující kapitolu. Při přepínání jazyka zůstává čtenář u stejného oddílu, pokud mají oba překlady stejné ID nadpisu.

Novou funkci přidejte jednou do `app/Features/Content/topics.php`. Stabilní ID `features.*` určuje jméno routy a společný technický slug určuje českou i anglickou cestu za kořenem `/funkce/` nebo `/en/features/`. Lokalizovaný nadpis a anotaci přidejte do `Content/{cs,en}/topics.php`, tělo článku do stejně pojmenovaných souborů obou jazyků. Přehled a navigace čtou jen lehká metadata; tělo a soubory ukázek načte `FeatureCatalog` až pro vybraný detail. Blok `source` používá neveřejné textové ukázky z `app/Examples/Code/`. Blok `demo` přijímá pouze `upload`, `limit` nebo `errors` a jeho popisky jsou v překladové skupině `feature_pages`.

Jedenáct ukázek používá stejné technické slugy v obou jazycích, například `/ukazky/book-import/` a `/en/examples/book-import/`. Jejich anotace jsou v `app/Language/{cs,en}/descriptions.php`. Přehled čte jen ID, titulky a anotace, nenačítá těla článků ani soubory s kódem. Obsahuje běžné odkazy a nepotřebuje parametr `tema` ani JavaScript k výběru detailu.

Vyhledávací index se při HTTP požadavku negeneruje. Po změně kapitol, ukázek nebo synonym spusťte:

```sh
php vendor/bin/lemonade documentation:search-index:generate
php vendor/bin/lemonade documentation:search-index:generate --check
```

První příkaz atomicky obnoví neveřejné soubory `storage/writable/documentation/search/cs.json` a `en.json`. Druhý lze použít v CI pro kontrolu chybějícího, poškozeného nebo zastaralého výstupu. Generátor zahrne anotaci kapitoly do prohledávaného textu. Do indexu neukládá doménu prostředí; cesty výsledků vznikají až při hledání ze stabilních ID.

### Sitemapy a robots.txt

Nativní Discovery čte veřejné stránky z `SiteRouteMap` přes `SiteSitemapProvider`. Česká mapa je na `/sitemap.xml`, anglická na `/en/sitemap.xml`; každá obsahuje jen kanonické adresy svého jazyka. XML jazykové alternativy neobsahuje, protože odkazy `rel="alternate"` zůstávají v HTML. Nativní `/robots.txt` uvádí absolutní adresy obou map. Automatická sitemap routa Frameworku je vypnutá a dvě pojmenované aplikační routy pouze filtrují nativní stream podle jazykové větve.

Frontend odešle dotaz teprve od dvou znaků na `GET /api/documentation/search`. API načte jen připravený index požadovaného jazyka. Při obyčejném otevření stránky se index nestahuje ani neprocházejí články a ukázky. Aplikační endpoint je zapnutý v `app/Config/Api.yaml`. Veřejný frameworkový health check běží na `/api/framework/health`; OpenAPI a dokumentace frameworkového API zůstávají vypnuté. HTML odpovědi minifikuje nativní middleware zapnutý v `app/Config/HtmlMinify.yaml`.

### Frontend

Pro změny stylů nebo skriptů použijte Node.js 22.12+ nebo 24. Sestavení běží přes Vite.

```sh
npm ci
npm run build
npm test
```

`npm run build` nejprve sestaví Vite assets a potom obnoví oba vyhledávací indexy. Při průběžných úpravách spusťte jednou `npm run build:index` a potom `npm run dev`, který sleduje frontendové soubory. Změny dokumentačního obsahu vyžadují nové `npm run build:index`. PHP server běží ve druhém terminálu. Barevnost, velikosti písma, mezery a breakpointy se upravují v `source/frontend/scss/abstracts/_tokens.scss`. Bootstrap čerpá ze stejných hodnot přes `scss/entries/vendor.scss`. Vlastní styly skládá `scss/entries/site.scss`. Skripty mají vstupní soubory v `source/frontend/js/entries/`.

Obrázky, písma, ikony a soubory ke stažení patří do `source/frontend/{images,fonts,favicon,download}`. Veřejné soubory vznikají v `public/assets/frontend/`. Při sestavení se tento adresář znovu vytvoří. Na server zkopírujte i `.vite/manifest.json`. Podle něj služba `SiteAssets` poskytuje layoutu aktuální adresy CSS a JavaScriptu.

### Kontroly a nasazení

```sh
composer qa
composer check-platform-reqs
php tests/documentation-routes.php
php tests/feature-routes.php
php tests/search-index.php
php tests/request-language.php
php tests/site.php
php tests/sitemaps.php
```

`composer qa` spouští PHP CS Fixer v kontrolním režimu, PHPStan level 8, PHPUnit, samostatné integrační skripty a kontrolu aktuálnosti vyhledávacích indexů. Vývojové závislosti `friendsofphp/php-cs-fixer`, `phpstan/phpstan`, `phpstan/phpstan-strict-rules` a `phpunit/phpunit` jsou zamčené v `composer.lock`; produkční instalace je může vynechat přes `composer install --no-dev` až po dokončení buildu a QA.

`tests/request-language.php` střídá jazyky na jednom kernelu. `tests/site.php` prochází 238 HTML výstupů a ověřuje mimo jiné odkazy na překlady, stavové kódy, metadata, obě lokalizované sitemapy a soubory z manifestu. `tests/sitemaps.php` porovnává 118 českých a 118 anglických URL se skutečnými HTML canonical, kontroluje prázdný průnik, XML namespace, opakované požadavky na jednom kernelu a oba odkazy v robots.txt. `tests/documentation-routes.php` nezávisle kontroluje 53 kapitol a 14 párů kategorií včetně vyřazených lokalizovaných cest. `tests/feature-routes.php` kontroluje 21 párů funkcí, jejich pořadí, oddíly, související odkazy, tři dema, všech 11 ukázek a osm zaniklých českých adres. `tests/search-api.php` pokrývá řazení, aliasy, oddíly, oba jazyky a odpovědi 400 a 503. `tests/translations.php` hlídá shodu vnořených klíčů a pojmenovaných parametrů obou jazyků. `npm test` ověřuje 16 nastavení simulátoru rate limiteru v obou jazycích, ochranu proti dvojí inicializaci a chování vzdáleného hledání, přepínače jazyka, kopírování, záložek, uploadu a ukázky publikací v jsdom bez Playwrightu.

Document root nastavte na `public/` a povolte PHP zápis do `storage/writable/`. Pro Apache je přiložený `public/.htaccess` s pravidly pro mod_rewrite. U Nginxu předejte požadavky na neexistující soubory do `/index.php`. Na sdílený hosting přeneste výstup `npm run build` včetně `.vite/manifest.json` a obou neveřejných JSON indexů, nebo po nasazení spusťte `php vendor/bin/lemonade documentation:search-index:generate`. Generování probíhá před zpřístupněním nové verze, ne při HTTP požadavku.

Při aktualizaci instalace, která používala dřívější veřejný index, jednorázově odstraňte `public/manual-index.js` a `public/en/manual-index.js`. Tyto soubory už build nevytváří a obě adresy musí vracet 404. V prostředí nastavte `APP_BASE_URL` na adresu webu včetně protokolu, bez query nebo fragmentu. Lokální `.env` ji nastavuje na `https://lemonadeframework.ddev.site`. Vývojové a testovací prostředí má indexaci vypnutou; produkční režim ji povolí pouze pro HTTPS adresu.
