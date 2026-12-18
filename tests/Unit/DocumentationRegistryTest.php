<?php

declare(strict_types=1);

namespace App\Tests;

use App\Documentation\DocumentationRegistry;
use PHPUnit\Framework\TestCase;

final class DocumentationRegistryTest extends TestCase
{
    public function testRegistryHasStableUniqueStructure(): void
    {
        self::assertCount(14, DocumentationRegistry::categories());
        self::assertCount(53, DocumentationRegistry::ids());
        self::assertSame(DocumentationRegistry::ids(), array_values(array_unique(DocumentationRegistry::ids())));

        $paths = [];
        foreach (DocumentationRegistry::routes() as $pair) {
            array_push($paths, ...array_values($pair));
            self::assertStringEndsNotWith('/', $pair['cs']);
            self::assertStringEndsNotWith('/', $pair['en']);
            self::assertSame(
                substr($pair['cs'], strlen('/dokumentace')),
                substr($pair['en'], strlen('/en/documentation')),
            );
        }
        self::assertCount(106, array_unique($paths));

        foreach (DocumentationRegistry::categoryRoutes() as $pair) {
            array_push($paths, ...array_values($pair));
            self::assertStringEndsNotWith('/', $pair['cs']);
            self::assertStringEndsNotWith('/', $pair['en']);
        }
        self::assertCount(134, array_unique($paths));
    }

    public function testNeighborsCrossCategoryBoundary(): void
    {
        self::assertSame([
            'previous' => 'documentation.configuration',
            'next' => 'documentation.lifecycle',
        ], DocumentationRegistry::neighbors('documentation.environment'));
    }
}
