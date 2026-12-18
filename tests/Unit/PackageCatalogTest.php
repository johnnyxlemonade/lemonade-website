<?php

declare(strict_types=1);

namespace App\Tests;

use App\Ecosystem\PackageCatalog;
use PHPUnit\Framework\TestCase;

final class PackageCatalogTest extends TestCase
{
    public function testIssueTargetsComeFromExplicitRepositories(): void
    {
        $catalog = new PackageCatalog();
        self::assertSame(
            'https://github.com/johnnyxlemonade/admin-platform/issues',
            $catalog->issues()['ecosystem.admin-platform'],
        );
        self::assertSame(PackageCatalog::ids(), array_keys($catalog->issues()));
    }
}
