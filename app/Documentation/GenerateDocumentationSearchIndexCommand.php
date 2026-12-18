<?php

declare(strict_types=1);

namespace App\Documentation;

use App\Frontend\SiteNavigationFactory;
use Lemonade\Framework\Cli\CommandInterface;
use Lemonade\Framework\Cli\CommandOutput;

/**
 * Generuje oba lokalizovane indexy dokumentace nebo kontroluje jejich aktualnost
 */
final readonly class GenerateDocumentationSearchIndexCommand implements CommandInterface
{
    public function __construct(
        private DocumentationSearchIndex $generator,
        private DocumentationSearchIndexStorage $storage,
        private SiteNavigationFactory $navigation,
        private CommandOutput $output,
    ) {}

    public function name(): string
    {
        return 'documentation:search-index:generate';
    }

    public function description(): string
    {
        return 'Generates localized documentation search indexes.';
    }

    /**
     * @param list<string> $args
     */
    public function run(array $args): int
    {
        if ($args !== [] && $args !== ['--check']) {
            $this->output->errorln('Usage: documentation:search-index:generate [--check]');

            return 2;
        }

        $indexes = [
            'cs' => $this->generator->generate($this->navigation->create('cs')),
            'en' => $this->generator->generate($this->navigation->create('en')),
        ];

        if ($args === ['--check']) {
            if (!$this->storage->isCurrent($indexes)) {
                $this->output->errorln('Documentation search indexes are missing or stale.');

                return 1;
            }
            $this->output->writeln('Documentation search indexes are current.');

            return 0;
        }

        $this->storage->write($indexes);
        $this->output->writeln('Generated Czech and English documentation search indexes.');

        return 0;
    }
}
