<?php

declare(strict_types=1);

namespace App\Documentation;

use App\Frontend\SiteNavigationFactory;
use Lemonade\Framework\Api\Http\Response\ApiResponseFactory;
use Lemonade\Framework\Api\Http\Response\ProblemDetailsFactory;
use Lemonade\Framework\Http\HttpStatus;
use Lemonade\Framework\Validation\FormValidation;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

/**
 * Overuje vyhledavaci dotaz a vraci bezpecnou API odpoved
 */
final readonly class DocumentationSearchController
{
    public function __construct(
        private DocumentationSearch $search,
        private SiteNavigationFactory $navigation,
        private FormValidation $validation,
        private ApiResponseFactory $responses,
        private ProblemDetailsFactory $problems,
        private LoggerInterface $logger,
    ) {}

    public function search(ServerRequestInterface $request): ResponseInterface
    {
        $query = $request->getQueryParams()['q'] ?? null;
        $locale = $request->getQueryParams()['locale'] ?? null;
        if (!is_string($query) || !is_string($locale)) {
            return $this->invalid($request);
        }

        $query = trim($query);
        $schema = $this->validation->schema();
        $schema->field('q')->required()->minLength(2)->maxLength(120);
        $schema->field('locale')->required()->inList(['cs', 'en']);
        $result = $this->validation->validate(['q' => $query, 'locale' => $locale], $schema);
        if (!$result->isValid()) {
            return $this->invalid($request);
        }

        try {
            $navigation = $this->navigation->create($locale);

            return $this->responses->ok($this->search->search($query, $locale, $navigation->urls));
        } catch (RuntimeException $exception) {
            $this->logger->error('Documentation search index could not be read.', [
                'locale' => $locale,
                'exception' => $exception,
            ]);

            return $this->problems->create(
                status: HttpStatus::SERVICE_UNAVAILABLE->value,
                title: 'Search unavailable',
                detail: 'Documentation search is temporarily unavailable.',
                request: $request,
                type: 'https://lemonadeframework.cz/problems/documentation-search-unavailable',
            );
        }
    }

    private function invalid(ServerRequestInterface $request): ResponseInterface
    {
        return $this->problems->create(
            status: HttpStatus::BAD_REQUEST->value,
            title: 'Invalid search request',
            detail: 'Use a text query between 2 and 120 characters and locale cs or en.',
            request: $request,
            type: 'https://lemonadeframework.cz/problems/invalid-documentation-search',
        );
    }
}
