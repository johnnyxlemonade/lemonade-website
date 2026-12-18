<?php

declare(strict_types=1);

namespace App\Frontend\Page;

use Lemonade\Framework\Http\Exception\NotFoundHttpException;
use Lemonade\Framework\Routing\RouteMatch;
use Lemonade\Framework\Routing\RouteRequestAttributes;
use LogicException;
use Psr\Http\Message\ServerRequestInterface;

final readonly class SitePage
{
    public string $section;

    public function __construct(
        public string $id,
        public string $locale,
    ) {
        $this->section = explode('.', $id, 2)[0];
    }

    public static function fromRequest(ServerRequestInterface $request): self
    {
        $match = $request->getAttribute(RouteRequestAttributes::MATCH);
        if (!$match instanceof RouteMatch || $match->name() === null || $match->name() === '') {
            throw new LogicException('Expected a named website route.');
        }

        [$locale, $id] = explode('.', $match->name(), 2);
        if (($id === 'documentation' || str_starts_with($id, 'documentation.'))
            && str_ends_with($request->getUri()->getPath(), '/')) {
            throw NotFoundHttpException::create('Documentation URL must not end with a slash.');
        }

        return new self(id: $id, locale: $locale);
    }
}
