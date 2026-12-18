<?php

declare(strict_types=1);

namespace App\Documentation;

use Lemonade\Framework\Api\Endpoint\ApiAccess;
use Lemonade\Framework\Api\Endpoint\ApiEndpointMetadata;
use Lemonade\Framework\Api\Endpoint\ApiEndpointProviderInterface;
use Lemonade\Framework\Api\Endpoint\ApiEndpointRegistry;
use Lemonade\Framework\Routing\ControllerAction;

/**
 * Registruje verejne hledani dokumentace do nativniho API registru
 */
final readonly class DocumentationSearchEndpointProvider implements ApiEndpointProviderInterface
{
    public function register(ApiEndpointRegistry $registry): void
    {
        $registry->get(
            path: '/documentation/search',
            controllerAction: ControllerAction::for(DocumentationSearchController::class, 'search'),
            name: 'documentation.search',
            summary: 'Search framework documentation',
            description: 'Returns the best matching documentation chapters for one supported locale.',
            access: ApiAccess::Public,
            metadata: new ApiEndpointMetadata(tags: ['Documentation']),
        );
    }
}
