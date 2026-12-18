<?php

declare(strict_types=1);

namespace App\EmailDemo;

use Lemonade\Framework\Api\Http\Response\ApiResponseFactory;
use Lemonade\Framework\Api\Http\Response\ProblemDetailsFactory;
use Lemonade\Framework\Http\HttpStatus;
use Lemonade\Framework\Localization\TranslatorInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Prijima pouze omezeny JSON kontrakt a neuklada zadna demonstracni data
 */
final readonly class EmailDemoController
{
    public function __construct(
        private Example\EmailExampleCatalog $examples,
        private ApiResponseFactory $responses,
        private ProblemDetailsFactory $problems,
        private TranslatorInterface $translator,
    ) {}

    public function render(ServerRequestInterface $request): ResponseInterface
    {
        if (!$this->isSameOriginFetch($request)) {
            return $this->accessDenied($request);
        }

        try {
            $query = $request->getQueryParams();
            $id = $query['example'] ?? null;
            if (!is_string($id)) {
                throw new EmailDemoInputException('example');
            }

            return $this->responses->ok($this->examples->render($id));
        } catch (EmailDemoInputException $exception) {
            return $this->problem($request, HttpStatus::UNPROCESSABLE_ENTITY, $exception->field);
        }
    }

    private function isSameOriginFetch(ServerRequestInterface $request): bool
    {
        return strtolower($request->getHeaderLine('X-Requested-With')) === 'xmlhttprequest'
            && strtolower($request->getHeaderLine('Sec-Fetch-Site')) === 'same-origin'
            && strtolower($request->getHeaderLine('Sec-Fetch-Mode')) === 'cors';
    }

    private function accessDenied(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->requestLocale($request);

        return $this->problems->create(
            status: HttpStatus::FORBIDDEN->value,
            title: $this->translator->get('email_demo.error', locale: $locale),
            detail: $this->translator->get('email_demo.forbidden', locale: $locale),
            request: $request,
            type: 'https://lemonadeframework.cz/problems/email-demo-access-denied',
        );
    }

    private function problem(ServerRequestInterface $request, HttpStatus $status, string $field): ResponseInterface
    {
        $locale = $this->requestLocale($request);

        return $this->problems->create(
            status: $status->value,
            title: $this->translator->get('email_demo.error', locale: $locale),
            detail: $this->translator->get('email_demo.invalid', locale: $locale),
            request: $request,
            type: 'https://lemonadeframework.cz/problems/invalid-email-demo',
            extensions: ['field' => $field],
        );
    }

    private function requestLocale(ServerRequestInterface $request): string
    {
        $language = strtolower(substr($request->getHeaderLine('Accept-Language'), 0, 2));

        return $language === 'en' ? 'en' : 'cs';
    }
}
