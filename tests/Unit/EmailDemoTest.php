<?php

declare(strict_types=1);

namespace App\Tests;

use App\EmailDemo\Example\EmailExampleCatalog;
use Composer\InstalledVersions;
use Lemonade\EmailGenerator\EmailGenerator;
use Lemonade\Framework\Localization\TranslatorInterface;
use PHPUnit\Framework\TestCase;

/**
 * Overuje katalog skutecnych ukazek dodanych balickem Email Generator
 */
final class EmailDemoTest extends TestCase
{
    public function testCatalogPublishesAndRendersEveryCompletePackageExample(): void
    {
        $packagePath = InstalledVersions::getInstallPath('johnnyxlemonade/email-generator');
        self::assertNotNull($packagePath);

        $emailFiles = glob($packagePath . '/examples/php/example-*.php');
        self::assertIsArray($emailFiles);
        self::assertNotEmpty($emailFiles);

        $generator = require $packagePath . '/examples/app/bootstrap.php';
        self::assertInstanceOf(EmailGenerator::class, $generator);

        $translations = [
            'cs' => require dirname(__DIR__, 2) . '/app/Language/cs/email_examples.php',
            'en' => require dirname(__DIR__, 2) . '/app/Language/en/email_examples.php',
        ];
        $translator = self::createStub(TranslatorInterface::class);
        $translator->method('get')->willReturnCallback(
            static function (string $key, array $replacements = [], ?string $locale = null) use ($translations): string {
                $item = substr($key, strlen('email_examples.'));

                return $translations[$locale ?? 'cs'][$item] ?? $key;
            },
        );
        $catalog = new EmailExampleCatalog($generator, $translator);
        $listing = $catalog->listing('cs');

        self::assertCount(count($emailFiles), $listing);
        self::assertContains('order-receipt', array_column($listing, 'id'));
        self::assertNotContains('component-rich-text', array_column($listing, 'id'));
        self::assertSame('content', $listing[0]['section']);
        self::assertSame('Základní e-mail', $listing[0]['label']);
        self::assertSame('Basic email', $catalog->listing('en')[0]['label']);

        foreach ($listing as $example) {
            $result = $catalog->render($example['id']);

            self::assertStringContainsString('<!DOCTYPE html>', $result['previewHtml']);
            self::assertStringNotContainsString('<script', strtolower($result['previewHtml']));
            self::assertDoesNotMatchRegularExpression(
                '/\b(?:emails|order)\.[a-z_]+\b/',
                strip_tags($result['previewHtml']),
                sprintf('Example "%s" contains an unresolved translation key.', $example['id']),
            );
        }
    }
}
