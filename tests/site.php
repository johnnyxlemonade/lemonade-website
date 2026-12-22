<?php

declare(strict_types=1);

use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

function check(bool $valid, string $message): void
{
    if (!$valid) {
        throw new RuntimeException($message);
    }
}

function readRequired(string $path): string
{
    $contents = file_get_contents($path);
    if (!is_string($contents)) {
        throw new RuntimeException("Could not read $path");
    }

    return $contents;
}

function readFooter(string $html, string $path): string
{
    if (preg_match('~<footer class="site-footer">.*?</footer>~s', $html, $footer) !== 1) {
        throw new RuntimeException("Footer HTML at $path");
    }

    return $footer[0];
}

$context = (new ApplicationContextFactory())->fromGlobals($root);
$kernel = (new KernelFactory())->create($context);
$routes = require $root . '/app/Config/Pages.php';
$pageTitles = ['cs' => [], 'en' => []];
$read = static function (string $path, int $status = 200) use ($kernel): string {
    $request = new ServerRequest('GET', 'http://localhost' . $path);
    $response = $kernel->run($request);
    check($response->getStatusCode() === $status, "HTTP {$response->getStatusCode()} at $path");
    $body = (string) $response->getBody();
    check($body !== '' && !str_contains($body, 'Fatal error:'), "Invalid response at $path");
    return $body;
};

// Only the PSR-7 URI changes between requests on this kernel.
foreach (['/en/unknown?ref=cs' => 'en', '/enough' => 'cs', '/en/test/' => 'en', '/test?next=/en/' => 'cs'] as $path => $lang) {
    $request = new ServerRequest('GET', 'http://localhost' . $path);
    $response = $kernel->run($request);
    check($response->getStatusCode() === 404, "Incorrect status at $path");
    check(str_contains((string) $response->getBody(), 'class="no-js" lang="' . $lang . '"'), "Wrong error language at $path");
    check($response->getHeaderLine('Content-Language') === $lang, "Wrong Content-Language at $path");
}

$frontend = $root . '/public/assets/frontend/';
$entries = json_decode(readRequired($frontend . '.vite/manifest.json'), true, flags: JSON_THROW_ON_ERROR);
foreach ($entries as $entry) {
    check(is_file($frontend . $entry['file']), 'Missing asset ' . $entry['file']);
    foreach ($entry['imports'] ?? [] as $import) {
        check(isset($entries[$import]), "Missing module $import");
    }
}
$styles = $entries['source/frontend/scss/entries/site.scss']['file'];
$vendor = $entries['source/frontend/scss/entries/vendor.scss']['file'];
$script = $entries['source/frontend/js/entries/frontend.js']['file'];
$themeScript = $entries['source/frontend/js/entries/theme.js']['file'];
$css = readRequired($frontend . $styles);
preg_match_all('~url\([\'"]?(/assets/frontend/fonts/[^)\'"]+\.woff2)[\'"]?\)~', $css, $fonts);
check(count($fonts[1]) > 0, 'No local fonts');
foreach ($fonts[1] as $font) {
    check(is_file($root . '/public' . $font), "Missing font $font");
}

$total = 0;
foreach ($routes as $id => $pair) {
    $missing = $id === 'missing';
    foreach ($pair as $lang => $path) {
        check($path === '/' || !str_ends_with($path, '/'), "Trailing slash in route map at $path");
        $other = $pair[$lang === 'cs' ? 'en' : 'cs'];
        $html = $read($path, $missing ? 404 : 200);
        check(str_contains($html, '<html class="no-js" lang="' . $lang . '">'), "Wrong language at $path");
        check(substr_count($html, '<h1') === 1, "Heading count at $path");
        check(substr_count($html, '<title>') === 1, "Title count at $path");
        check(str_contains($html, 'href="' . $other . '" title="'), "Language switch at $path");
        check(substr_count($html, '<footer class="site-footer">') === 1, "Footer count at $path");
        $footer = readFooter($html, $path);
        check(substr_count($footer, 'data-footer-group=') === 3, "Footer groups at $path");
        check(substr_count($footer, 'data-footer-link') === 13, "Footer links at $path");
        check(substr_count($footer, 'data-language-switch') === 1, "Footer language switch at $path");
        check(substr_count($footer, 'aria-current="true"') === 1, "Footer current language at $path");
        check(substr_count($footer, 'href="https://github.com/johnnyxlemonade/framework"') === 1, "Footer GitHub at $path");
        check(substr_count($footer, 'href="https://packagist.org/users/johnnyxlemonade/"') === 1, "Footer Packagist at $path");
        $pixeleafLink = 'href="https://pixeleafjs.lemonadeframework.cz/"';
        check(substr_count($footer, $pixeleafLink) === 1, "Footer Pixeleaf at $path");
        check(substr_count($html, $pixeleafLink) === ($id === 'ecosystem' ? 2 : 1), "Pixeleaf link placement at $path");
        if ($id === 'ecosystem') {
            check(str_contains($html, 'pixeleaf-light.svg') && str_contains($html, 'pixeleaf-dark.svg'), "Pixeleaf logos at $path");
            check(str_contains($html, $lang === 'cs' ? 'Navštívit projekt' : 'Visit project'), "Pixeleaf link label at $path");
        }
        check(str_contains($footer, 'href="mailto:honzamudrak@gmail.com"'), "Footer email at $path");
        check(str_contains($footer, '© ' . date('Y') . ' Johnny X. Lemonade'), "Footer year at $path");
        preg_match_all('~<details class="footer-group" data-footer-group="([^"]+)"[^>]*>(.*?)</details>~s', $footer, $footerGroups, PREG_SET_ORDER);
        check(array_column($footerGroups, 1) === ['footerFramework', 'footerDevelopers', 'footerProject'], "Footer group order at $path");
        foreach ([4, 4, 5] as $groupIndex => $linkCount) {
            check(substr_count($footerGroups[$groupIndex][2], 'data-footer-link') === $linkCount, "Footer group size at $path");
        }
        check(!str_contains($html, 'Lemonade CMS ['), "Wrong generator at $path");
        check(substr_count($html, 'rel="canonical"') === ($missing ? 0 : 1), "Canonical at $path");
        check(substr_count($html, 'rel="alternate"') === ($missing ? 0 : 3), "Alternates at $path");
        preg_match_all('~(?:src|href|content)="(?:https?://[^/"]+)?/assets/frontend/([^"?]+)(?:\?v=([^"]+))?"~', $html, $assets, PREG_SET_ORDER);
        foreach ($assets as $asset) {
            $file = $asset[1];
            check(is_file($frontend . $file), "Missing $file at $path");
        }
        foreach ([$vendor, $styles, $script] as $common) {
            check(in_array($common, array_column($assets, 1), true), "Missing $common at $path");
        }
        check(str_contains($html, '<script src="/assets/frontend/' . $themeScript . '"></script>'), "Theme script at $path");
        check(strpos($html, $themeScript) < strpos($html, '<link rel="stylesheet"'), "Theme script order at $path");
        check(substr_count($html, 'data-theme-control') === 1, "Theme control count at $path");
        check(substr_count($html, 'class="theme-icon ') === 2, "Theme icon count at $path");
        $contentsToggleCount = substr_count($html, 'data-bs-target="#side"');
        $contentsPanelCount = substr_count($html, 'id="side"');
        check($contentsToggleCount <= 1, "Contents toggle count at $path");
        check($contentsPanelCount <= 1, "Contents panel count at $path");
        check($contentsToggleCount === $contentsPanelCount, "Contents toggle target at $path");
        check(substr_count($html, 'rel="preload"') === 2, "Font preload count at $path");
        check(substr_count($html, 'as="font" type="font/woff2" crossorigin') === 2, "Font preload attributes at $path");
        $moduleScript = strpos($html, '<script type="module"');
        check($moduleScript !== false && $moduleScript > strpos($html, '<footer'), "JavaScript placement at $path");
        check($moduleScript < strpos($html, '</body>'), "JavaScript outside body at $path");
        check(substr_count($html, '<script type="module"') === 1, "JavaScript entry count at $path");
        $modulePreload = strpos($html, '<link rel="modulepreload"');
        if ($modulePreload !== false) {
            check($modulePreload > strpos($html, '<footer'), "Module preload placement at $path");
            check($modulePreload < $moduleScript, "Module preload order at $path");
        }
        if ($id === 'documentation.lifecycle') {
            $sample = trim(readRequired(__DIR__ . '/request-language.php'));
            preg_match('~<code class="sample-code" id="practice-test-jazyka-1">(.*?)</code>~s', $html, $renderedSample);
            $renderedCode = html_entity_decode($renderedSample[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
            check($renderedCode === $sample, "Outdated language test in $lang");
        }
        if ($missing) {
            check(str_contains($html, 'noindex'), "Error page indexing at $path");
        } else {
            check(str_contains($html, "/assets/frontend/images/social/$lang.png"), "Wrong image at $path");
            if (preg_match('~<title>(.*?)</title>~s', $html, $title) !== 1) {
                throw new RuntimeException("Missing title at $path");
            }
            check(!in_array($title[1], $pageTitles[$lang], true), "Duplicate title at $path");
            $pageTitles[$lang][] = $title[1];
            foreach (['og:title', 'twitter:title'] as $name) {
                check(str_contains($html, '"' . $name . '" content="' . $title[1] . '"'), "Card title at $path");
            }
            if (preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $data) !== 1) {
                throw new RuntimeException("Missing JSON-LD at $path");
            }
            $structuredData = strpos($html, '<script type="application/ld+json">');
            check($structuredData !== false && $structuredData > strpos($html, '<footer'), "JSON-LD placement at $path");
            check($structuredData < strpos($html, '</body>'), "JSON-LD outside body at $path");
            $graph = json_decode($data[1], true, flags: JSON_THROW_ON_ERROR);
            $page = $graph['@graph'][2];
            check($page['inLanguage'] === $lang, "JSON-LD at $path");
            if ($id !== 'home') {
                $items = $page['breadcrumb']['itemListElement'];
                $trailLength = str_starts_with($id, 'documentation.category.')
                    ? 3
                    : (str_starts_with($id, 'documentation.') ? 4 : (str_contains($id, '.') ? 3 : 2));
                check(count($items) === $trailLength, "Trail length at $path");
                check(parse_url($items[0]['item'], PHP_URL_PATH) === $routes['home'][$lang], "Trail home at $path");
                check(parse_url(end($items)['item'], PHP_URL_PATH) === $path, "Trail destination at $path");
                check(str_contains($html, '<li aria-current="page">' . e(end($items)['name']) . '</li>'), "Trail label at $path");
            } else {
                check(substr_count($html, 'itemscope itemtype="https://schema.org/ItemList"') === 2, "Homepage lists at $path");
                check(substr_count($html, 'itemprop="itemListElement"') > 2, "Homepage list items at $path");
            }
        }
        preg_match_all('~\sid="([^"]+)"~', $html, $ids);
        check(count($ids[1]) === count(array_unique($ids[1])), "Duplicate ID at $path");
        $total++;
    }
}
$expectedTotal = 238;
check($total === $expectedTotal, "Expected $expectedTotal HTML outputs, got $total");
foreach (['/' => 'cs', '/en/' => 'en'] as $prefix => $lang) {
    $error = $read($prefix . 'test/missing', 404);
    check(str_contains($error, '<html class="no-js" lang="' . $lang . '">'), "Wrong 404 language $lang");
    $manifest = json_decode($read($prefix . 'manifest.webmanifest'), true, flags: JSON_THROW_ON_ERROR);
    check($manifest['start_url'] === $routes['home'][$lang], "Manifest start URL $lang");
    foreach ($manifest['icons'] as $icon) {
        check(is_file($root . '/public' . $icon['src']), 'Missing icon ' . $icon['src']);
    }
    $llms = $read($prefix . 'llms.txt');
    check(str_contains($llms, $routes['documentation.category.database'][$lang]), "llms.txt category $lang");
    check(str_contains($llms, $routes['documentation.query-builder'][$lang]), "llms.txt chapter $lang");
    check(str_contains($llms, $routes['features.rate-limiter'][$lang]), "llms.txt feature $lang");
    check(str_contains($read($prefix . 'humans.txt'), 'Jan Mudrák'), "humans.txt $lang");
}
foreach (['/sitemap.xml', '/en/sitemap.xml'] as $sitemapPath) {
    $map = $read($sitemapPath);
    preg_match_all('~<loc>([^<]+)</loc>~', $map, $locations);
    check(count($locations[1]) === 118, "Invalid sitemap URL count at $sitemapPath");
    check(count($locations[1]) === count(array_unique($locations[1])), "Duplicate sitemap URL at $sitemapPath");
    check(!str_contains($map, '404.html') && !str_contains($map, '#') && !str_contains($map, 'xhtml:link'), "Invalid sitemap destination at $sitemapPath");
}
$robots = $read('/robots.txt');
check(substr_count($robots, 'Sitemap: https://lemonadeframework.ddev.site/sitemap.xml') === 1, 'Czech sitemap missing from robots.txt');
check(substr_count($robots, 'Sitemap: https://lemonadeframework.ddev.site/en/sitemap.xml') === 1, 'English sitemap missing from robots.txt');
foreach (['/manual-index.js', '/en/manual-index.js'] as $path) {
    check($read($path, 404) !== '', "Retired search index at $path");
}
$health = json_decode($read('/api/framework/health'), true, flags: JSON_THROW_ON_ERROR);
check(($health['data']['status'] ?? null) === 'ok', 'Framework health response');
$minifiedHome = $read('/');
check(str_starts_with($minifiedHome, '<!doctype html><html'), 'HTML minification');
echo "$total pages, both languages, error responses, search, metadata, localized sitemaps and assets OK\n";
