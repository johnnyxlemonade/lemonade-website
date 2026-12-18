<?php

declare(strict_types=1);

namespace App\Http;

use App\Documentation\DocumentationPageData;
use App\Frontend\FrontendPageRenderer;
use App\Frontend\Page\SitePage;
use Lemonade\Framework\Core\Context\ApplicationContext;
use Lemonade\Framework\Http\Error\ExceptionResponseResolverInterface;
use Lemonade\Framework\Http\Exception\NotFoundHttpException;
use Lemonade\Framework\Http\HttpStatus;
use Lemonade\Framework\Routing\Exception\RouteNotFoundException;
use Lemonade\Framework\View\ViewRendererInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;

final readonly class WebsiteExceptionResolver implements ExceptionResponseResolverInterface
{
    public function __construct(
        private ExceptionResponseResolverInterface $framework,
        private FrontendPageRenderer $pages,
        private ViewRendererInterface $views,
        private ApplicationContext $context,
        private DocumentationPageData $documentation,
    ) {}

    public function resolve(
        Throwable $exception,
        ServerRequestInterface $request,
    ): ?ResponseInterface {
        $response = $this->framework->resolve($exception, $request);

        if ($response !== null) {
            return $response;
        }

        $missing = $exception instanceof RouteNotFoundException || $exception instanceof NotFoundHttpException;

        if (!$missing && $this->context->isDevelopment()) {
            return null;
        }

        $path = $request->getUri()->getPath();
        $lang = $path === '/en' || str_starts_with($path, '/en/') ? 'en' : 'cs';

        try {
            if ($missing) {
                return $this->pages->render(
                    page: new SitePage(id: 'missing', locale: $lang),
                    view: 'missing',
                    data: $this->documentation->overview($lang),
                    status: HttpStatus::NOT_FOUND->value,
                );
            }

            return $this->views->render(
                template: 'errors.500',
                data: ['lang' => $lang],
                status: HttpStatus::INTERNAL_SERVER_ERROR->value,
            )->withHeader('Content-Language', $lang);
        } catch (Throwable) {
            // Pri selhani sablony zustane dostupna vychozi chybova odpoved frameworku.
            return null;
        }
    }
}
