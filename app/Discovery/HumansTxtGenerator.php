<?php

declare(strict_types=1);

namespace App\Discovery;

use App\Frontend\SiteNavigation;
use App\Frontend\SiteUrlResolver;

/**
 * Sestavuje lokalizovane verejne informace o webu
 */
final readonly class HumansTxtGenerator
{
    public function __construct(
        private SiteUrlResolver $urls,
    ) {}

    public function generate(SiteNavigation $navigation): string
    {
        $text = require __DIR__ . '/Content/' . $navigation->locale . '.php';
        return str_replace('{contact}', $this->urls->absolute($navigation->urls->path('contact')), $text) . "\n";
    }
}
