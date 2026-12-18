<?php

declare(strict_types=1);

namespace App\Ecosystem;

/**
 * Popisuje stabilni identitu a verejne adresy jednoho Composer balicku
 */
final readonly class PackageInfo
{
    public function __construct(
        private string $id,
        private string $composerName,
        private string $repositoryUrl,
        private ?string $issuesUrl = null,
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getComposerName(): string
    {
        return $this->composerName;
    }

    public function getRepositoryUrl(): string
    {
        return $this->repositoryUrl;
    }

    public function getIssuesUrl(): string
    {
        return $this->issuesUrl ?? $this->repositoryUrl . '/issues';
    }
}
