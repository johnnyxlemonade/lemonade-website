<?php

declare(strict_types=1);

namespace App\EmailDemo\Example;

use App\EmailDemo\EmailDemoInputException;
use Composer\InstalledVersions;
use Lemonade\EmailGenerator\EmailGenerator;
use Lemonade\Framework\Localization\TranslatorInterface;

/**
 * Objevuje a lazy spousti puvodni ukazky z nainstalovaneho balicku
 */
final readonly class EmailExampleCatalog
{
    /** @var array<string, list<string>> */
    private const array SECTIONS = [
        'content' => [
            'basic-email',
            'button-group-and-steps',
            'complex-email',
            'editorial-magazine',
            'monthly-newsletter',
            'premium-invitation',
            'product-announcement',
            'welcome-onboarding',
        ],
        'account' => [
            'email-verification',
            'password-reset',
            'security-notification',
            'two-factor-code',
        ],
        'collaboration' => [
            'action-required-status',
            'approval-request',
            'document-package-delivery',
            'document-signature-request',
            'files-shared',
            'task-assigned',
            'team-invitation',
            'timeline-process',
        ],
        'operations' => [
            'appointment-rescheduled',
            'consultation-confirmation',
            'customer-feedback',
            'daily-notification-digest',
            'event-registration',
            'maintenance-announcement',
            'shipment-tracking',
            'support-ticket-update',
            'weekly-activity-report',
        ],
        'transactions' => [
            'order-receipt',
            'invoice-paid',
            'invoice-with-attachments',
            'payment-failed',
            'payment-reminder',
            'refund-confirmation',
            'subscription-renewal',
            'financial-data',
            'minimal-transactional',
        ],
    ];

    /** @var array<string, string> */
    private array $examples;

    public function __construct(
        private EmailGenerator $generator,
        private TranslatorInterface $translator,
    ) {
        $packagePath = InstalledVersions::getInstallPath('johnnyxlemonade/email-generator');
        if ($packagePath === null) {
            throw new \LogicException('The Email Generator package is not installed.');
        }

        $emailFiles = glob($packagePath . '/examples/php/example-*.php');
        if ($emailFiles === false || $emailFiles === []) {
            throw new \LogicException('The Email Generator package does not contain examples.');
        }

        sort($emailFiles, SORT_STRING);
        $examples = [];
        foreach ($emailFiles as $file) {
            $id = substr(basename($file, '.php'), strlen('example-'));
            $examples[$id] = $file;
        }
        $this->examples = $examples;
    }

    /** @return list<array{id: string, label: string, section: string}> */
    public function listing(string $locale): array
    {
        $listing = [];
        $listed = [];
        foreach (self::SECTIONS as $section => $ids) {
            foreach ($ids as $id) {
                if (!isset($this->examples[$id])) {
                    continue;
                }

                $listing[] = $this->listItem($id, $section, $locale);
                $listed[$id] = true;
            }
        }

        foreach (array_keys($this->examples) as $id) {
            if (!isset($listed[$id])) {
                $listing[] = $this->listItem($id, 'other', $locale);
            }
        }

        return $listing;
    }

    /** @return array{previewHtml: string} */
    public function render(string $id): array
    {
        $file = $this->examples[$id] ?? throw new EmailDemoInputException('example');
        $emails = $this->generator;
        $html = (static function (string $file, EmailGenerator $emails): mixed {
            return require $file;
        })($file, $emails);
        if (!is_string($html)) {
            throw new \LogicException(sprintf('Email example "%s" did not return HTML.', $id));
        }

        return ['previewHtml' => $html];
    }

    /** @return array{id: string, label: string, section: string} */
    private function listItem(string $id, string $section, string $locale): array
    {
        return [
            'id' => $id,
            'label' => $this->translator->get(
                'email_examples.' . str_replace('-', '_', $id),
                locale: $locale,
            ),
            'section' => $section,
        ];
    }

}
