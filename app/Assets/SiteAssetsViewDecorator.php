<?php

declare(strict_types=1);

namespace App\Assets;

use Lemonade\Framework\Container\ServiceDecoratorInterface;
use Lemonade\Framework\View\View;
use LogicException;

/**
 * Rozsiruje sluzbu View o adresy frontendovych souboru webu
 */
final readonly class SiteAssetsViewDecorator implements ServiceDecoratorInterface
{
    /**
     * Prebira pripravene adresy frontendovych souboru
     */
    public function __construct(
        private SiteAssets $siteAssets,
    ) {}

    /**
     * Zpristupnuje objekt siteAssets ve vsech sablonach webu
     */
    public function decorate(mixed $inner): View
    {
        if (!$inner instanceof View) {
            throw new LogicException('The site assets decorator requires the framework View service.');
        }

        $inner->share('siteAssets', $this->siteAssets);

        return $inner;
    }
}
