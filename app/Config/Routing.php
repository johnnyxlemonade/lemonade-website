<?php

declare(strict_types=1);

use App\Controllers\ArticleController;
use App\Controllers\EmailGeneratorPageController;
use App\Controllers\MetadataController;
use App\Controllers\PageController;
use App\Discovery\LocalizedSitemapController;
use App\EmailDemo\EmailDemoController;
use App\Frontend\SiteRouteMap;
use Lemonade\Framework\Routing\ControllerAction;
use Lemonade\Framework\Routing\Router;

return static function (Router $router): void {
    foreach (SiteRouteMap::pages() as $id => $languages) {
        if ($id === 'missing') {
            continue; // Stav 404 vraci obsluha vyjimky.
        }
        $target = match (true) {
            $id === 'ecosystem.email-generator' => EmailGeneratorPageController::class,
            SiteRouteMap::isArticle($id) => ArticleController::class,
            default => PageController::class,
        };
        foreach ($languages as $locale => $path) {
            $router->getNamed("$locale.$id", $path, ControllerAction::for($target, 'show'));
        }
    }

    $router->getNamed(
        'email-demo.render',
        '/email-generator/render',
        ControllerAction::for(EmailDemoController::class, 'render'),
    );

    $files = ['manifest.webmanifest', 'llms.txt', 'humans.txt'];
    foreach (['cs' => '/', 'en' => '/en/'] as $lang => $prefix) {
        foreach ($files as $file) {
            $router->getNamed("$lang.$file", $prefix . $file, ControllerAction::for(MetadataController::class, 'show'));
        }
    }
    $router->getNamed('cs.sitemap.xml', '/sitemap.xml', ControllerAction::for(LocalizedSitemapController::class, 'czech'));
    $router->getNamed('en.sitemap.xml', '/en/sitemap.xml', ControllerAction::for(LocalizedSitemapController::class, 'english'));
};
