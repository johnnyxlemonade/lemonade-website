<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Ecosystem\EcosystemPageData;
use App\EmailDemo\EmailDemoPageData;
use App\Frontend\FrontendPageRenderer;
use App\Frontend\Page\SitePage;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Inicializuje generator pouze na jedine strance balicku
 */
final readonly class EmailGeneratorPageController
{
    public function __construct(
        private FrontendPageRenderer $pages,
        private EcosystemPageData $ecosystem,
        private EmailDemoPageData $demo,
    ) {}

    public function show(ServerRequestInterface $request): ResponseInterface
    {
        $page = SitePage::fromRequest($request);
        $navigation = $this->pages->navigation($page->locale);
        $data = $this->ecosystem->article($page, $navigation->urls);
        $data['emailDemo'] = $this->demo->create($page->locale);

        return $this->pages->render($page, 'article', $data);
    }
}
