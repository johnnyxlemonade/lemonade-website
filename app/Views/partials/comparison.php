<?php

declare(strict_types=1);

use App\Frontend\Page\ComparisonBlock;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var ComparisonBlock $comparison
 */
?>
<div class="case-switch">
    <div class="runtime-switch" data-variants role="group" aria-label="<?= e($comparison->getAriaLabel()) ?>" hidden>
        <?php foreach ($comparison->getVariants() as $position => $variant): ?>
            <button type="button" aria-controls="<?= e($variant->getPanelId()) ?>" aria-pressed="<?= $position === 0 ? 'true' : 'false' ?>"><?= e($variant->getLabel()) ?></button>
        <?php endforeach; ?>
    </div>
    <?php foreach ($comparison->getVariants() as $variant): ?>
        <div id="<?= e($variant->getPanelId()) ?>">
            <?= $this->partial('partials.blocks', ['navigation' => $navigation, 'blocks' => [$variant->getCode()]]) ?>
            <?= $variant->getResult() ?>
        </div>
    <?php endforeach; ?>
</div>
