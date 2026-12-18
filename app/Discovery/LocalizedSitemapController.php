<?php

declare(strict_types=1);

namespace App\Discovery;

use Lemonade\Framework\Discovery\Sitemap\SitemapGenerator;
use Lemonade\Framework\Discovery\Sitemap\SitemapUrl;
use Lemonade\Framework\Http\HttpStatus;
use Lemonade\Framework\Http\Response\Responses;
use Lemonade\Framework\Support\BaseUrlResolver;
use LogicException;
use Psr\Http\Message\ResponseInterface;

/**
 * Streamuje samostatnou mapu pro konkretni jazykovou routu
 */
final readonly class LocalizedSitemapController
{
    public function __construct(
        private SitemapGenerator $generator,
        private BaseUrlResolver $baseUrl,
        private Responses $responses,
    ) {}

    public function czech(): ResponseInterface
    {
        return $this->response('cs');
    }

    public function english(): ResponseInterface
    {
        return $this->response('en');
    }

    private function response(string $locale): ResponseInterface
    {
        return $this->responses->stream(
            fn(): iterable => $this->generator->urlsetChunks($this->localizedUrls($locale)),
            HttpStatus::OK->value,
            'application/xml; charset=UTF-8',
        )
            ->withHeader('Content-Language', $locale)
            ->withHeader('X-Content-Type-Options', 'nosniff');
    }

    /** @return iterable<SitemapUrl> */
    private function localizedUrls(string $locale): iterable
    {
        $basePath = $this->basePath();
        foreach ($this->generator->urls() as $url) {
            $path = $this->relativePath($url, $basePath);
            $english = $path === '/en' || str_starts_with($path, '/en/');

            if (($locale === 'en') === $english) {
                yield $url;
            }
        }
    }

    private function basePath(): string
    {
        $path = parse_url($this->baseUrl->baseUrl(), PHP_URL_PATH);
        if ($path !== null && !is_string($path)) {
            throw new LogicException('Configured application base URL contains an invalid path.');
        }

        return rtrim($path ?? '', '/');
    }

    private function relativePath(SitemapUrl $url, string $basePath): string
    {
        $path = parse_url($url->loc(), PHP_URL_PATH);
        if (!is_string($path)) {
            throw new LogicException('Sitemap URL contains an invalid path.');
        }
        if ($basePath !== '' && $path !== $basePath && !str_starts_with($path, $basePath . '/')) {
            throw new LogicException('Sitemap URL is outside the configured application base path.');
        }

        $relative = substr($path, strlen($basePath));

        return '/' . ltrim($relative, '/');
    }
}
