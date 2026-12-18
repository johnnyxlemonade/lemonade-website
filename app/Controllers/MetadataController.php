<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Discovery\HumansTxtGenerator;
use App\Discovery\LlmsTxtGenerator;
use App\Discovery\WebManifestGenerator;
use App\Frontend\Page\SitePage;
use App\Frontend\SiteNavigationFactory;
use Lemonade\Framework\Http\Response\Responses;
use LogicException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final readonly class MetadataController
{
    public function __construct(
        private SiteNavigationFactory $navigation,
        private WebManifestGenerator $manifest,
        private HumansTxtGenerator $humans,
        private LlmsTxtGenerator $llms,
        private Responses $responses,
    ) {}

    public function show(ServerRequestInterface $request): ResponseInterface
    {
        $page = SitePage::fromRequest($request);
        $navigation = $this->navigation->create($page->locale);

        [$type, $body] = match ($page->id) {
            'humans.txt' => ['text/plain', $this->humans->generate($navigation)],
            'manifest.webmanifest' => ['application/manifest+json', $this->manifest->generate($navigation)],
            'llms.txt' => ['text/plain', $this->llms->generate($navigation)],
            default => throw new LogicException("Unknown metadata document $page->id"),
        };

        return $this->responses->text($body)
            ->withHeader('Content-Type', $type . '; charset=utf-8')
            ->withHeader('Content-Language', $page->locale)
            ->withHeader('X-Content-Type-Options', 'nosniff');
    }
}
