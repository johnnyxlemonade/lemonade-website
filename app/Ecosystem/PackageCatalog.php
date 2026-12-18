<?php

declare(strict_types=1);

namespace App\Ecosystem;

/**
 * Poskytuje canonical katalog balicku nezavisly na prezentacnim obsahu clanku
 */
final readonly class PackageCatalog
{
    /**
     * @var list<array{id: string, composer: string, repository: string, issues?: string}>
     */
    private const array PACKAGES = [
        [
            'id' => 'ecosystem.admin-platform',
            'composer' => 'johnnyxlemonade/admin-platform',
            'repository' => 'https://github.com/johnnyxlemonade/admin-platform',
        ],
        [
            'id' => 'ecosystem.cms-core',
            'composer' => 'johnnyxlemonade/cms-core',
            'repository' => 'https://github.com/johnnyxlemonade/cms-core',
        ],
        [
            'id' => 'ecosystem.cms-content-types',
            'composer' => 'johnnyxlemonade/admin-cms-content-types',
            'repository' => 'https://github.com/johnnyxlemonade/admin-cms-content-types',
        ],
        [
            'id' => 'ecosystem.cms-page',
            'composer' => 'johnnyxlemonade/admin-cms-page',
            'repository' => 'https://github.com/johnnyxlemonade/admin-cms-page',
        ],
        [
            'id' => 'ecosystem.cms-news',
            'composer' => 'johnnyxlemonade/admin-cms-news',
            'repository' => 'https://github.com/johnnyxlemonade/admin-cms-news',
        ],
        [
            'id' => 'ecosystem.admin-image',
            'composer' => 'johnnyxlemonade/admin-image',
            'repository' => 'https://github.com/johnnyxlemonade/admin-image',
        ],
        [
            'id' => 'ecosystem.email-generator',
            'composer' => 'johnnyxlemonade/email-generator',
            'repository' => 'https://github.com/johnnyxlemonade/email-generator',
        ],
        [
            'id' => 'ecosystem.profiler',
            'composer' => 'johnnyxlemonade/profiler',
            'repository' => 'https://github.com/johnnyxlemonade/profiler',
        ],
    ];

    /**
     * @return list<PackageInfo>
     */
    public function all(): array
    {
        return array_map(
            static function (array $package): PackageInfo {
                $package += ['issues' => null];

                return new PackageInfo($package['id'], $package['composer'], $package['repository'], $package['issues']);
            },
            self::PACKAGES,
        );
    }

    /** @return list<string> */
    public static function ids(): array
    {
        return array_column(self::PACKAGES, 'id');
    }

    /**
     * @return array<string, string>
     */
    public function issues(): array
    {
        $projects = [];
        foreach ($this->all() as $package) {
            $projects[$package->getId()] = $package->getIssuesUrl();
        }

        return $projects;
    }
}
