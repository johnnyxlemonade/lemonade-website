<?php

declare(strict_types=1);

use App\Features\FeatureDemoBlock;
use App\Frontend\Page\CodeBlock;
use App\Frontend\Page\ContentBlock;
use App\Frontend\Page\TrustedHtmlBlock;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var list<ContentBlock> $blocks
 */

$copy = $navigation->label('copy');
?>
<?php foreach ($blocks as $block): ?>
    <?php if ($block instanceof TrustedHtmlBlock): ?>
        <?php // Redakcni HTML pochazi z lokalnich souboru clanku.?>
        <?= $block->getHtml() ?>
    <?php elseif ($block instanceof CodeBlock): ?>
        <div class="snippet">
            <div class="file">
                <code><?= e($block->getFile()) ?></code>
                <button type="button" class="copy" data-target="<?= e($block->getId()) ?>"
                        aria-label="<?= e($copy) ?>" title="<?= e($copy) ?>"></button>
            </div>
            <pre tabindex="0" aria-label="<?= e($block->getAriaLabel()) ?>"><code class="sample-code" id="<?= e($block->getId()) ?>"><?= e($block->getCode()) ?></code></pre>
        </div>
    <?php elseif ($block instanceof FeatureDemoBlock): ?>
        <?= $this->partial('features.' . $block->getType(), ['labels' => $block->getLabels()]) ?>
    <?php endif; ?>
<?php endforeach; ?>
