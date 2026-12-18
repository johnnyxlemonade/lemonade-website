<?php

declare(strict_types=1);

namespace App\EmailDemo;

use App\EmailDemo\Example\EmailExampleCatalog;
use Lemonade\Framework\Localization\TranslatorInterface;

/**
 * Pripravuje prvni okamzite pouzitelny stav interaktivni sekce
 */
final readonly class EmailDemoPageData
{
    public function __construct(
        private EmailExampleCatalog $examples,
        private TranslatorInterface $translator,
    ) {}

    /** @return array<string, mixed> */
    public function create(string $locale): array
    {
        return [
            'labels' => $this->translator->group('email_demo', $locale),
            'examples' => $this->examples->listing($locale),
            'initialExample' => 'basic-email',
            'initialResult' => $this->examples->render('basic-email'),
        ];
    }
}
