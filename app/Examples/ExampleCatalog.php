<?php

declare(strict_types=1);

namespace App\Examples;

use App\Frontend\SitePageUrls;

/**
 * Udrzuje poradi a adresy ukazek bez nacitani jejich obsahu
 */
final readonly class ExampleCatalog
{
    public function __construct(private ExampleCodeLoader $examples) {}

    /** @return array{examples: array<string, string>} */
    public function overview(): array
    {
        $examples = require __DIR__ . '/Content/topics.php';

        return compact('examples');
    }

    /** @return list<string> */
    public static function ids(): array
    {
        $ids = array_keys(require __DIR__ . '/Content/topics.php');
        foreach ($ids as $id) {
            if (!is_string($id)) {
                throw new \LogicException('Example IDs must be strings.');
            }
        }

        return $ids;
    }

    /** @return array<string, array{cs: string, en: string}> */
    public static function routes(): array
    {
        $routes = [];
        foreach (require __DIR__ . '/Content/topics.php' as $id => $slug) {
            if (!is_string($id) || !is_string($slug)) {
                throw new \LogicException('Example routes must use string IDs and slugs.');
            }

            $routes[$id] = [
                'cs' => "/ukazky/$slug/",
                'en' => "/en/examples/$slug/",
            ];
        }

        return $routes;
    }

    /** @return array<string, string> */
    public function samples(string $page, SitePageUrls $urls): array
    {
        return match ($page) {
            'architecture' => [
                'article-provider' => $this->examples->load('pages/architecture/article-provider.txt'),
                'json-response' => $this->examples->load('pages/architecture/json-response.txt'),
                'first-or-create' => $this->examples->load('pages/architecture/first-or-create.txt'),
                'article-controller' => $this->examples->load($urls->locale === 'cs' ? 'examples/controllers/ArticleController.php-3.txt' : 'examples/controllers/ArticleController.php-5.txt'),
            ],
            'features' => [
                'feature-model' => $this->examples->load('pages/architecture/first-or-create.txt'),
                'feature-validation' => $this->examples->load($urls->locale === 'cs' ? 'pages/features/feature-validation-cs.txt' : 'pages/features/feature-validation-en.txt'),
                'feature-sitemap' => $this->examples->load('documentation/sitemap/vetsi-katalog.txt'),
                'citation-view' => $this->examples->load('pages/features/citation-view.txt'),
            ],
            'getting-started' => [
                'composer.json' => $this->examples->load($urls->locale === 'cs' ? 'documentation/installation/composer.json.txt' : 'documentation/installation/composer.json-2.txt'),
                'install' => $this->examples->load('pages/getting-started/install.txt'),
                'index.php' => $this->examples->load('documentation/installation/index.php.txt'),
                'Routing.php' => $this->examples->load('documentation/installation/Routing.php.txt'),
                'HomeController.php' => $this->examples->load($urls->locale === 'cs' ? 'documentation/installation/HomeController.php.txt' : 'documentation/installation/HomeController.php-2.txt'),
                'server' => $this->examples->load('documentation/installation/lokalni-server.txt'),
            ],
            default => [],
        };
    }
}
