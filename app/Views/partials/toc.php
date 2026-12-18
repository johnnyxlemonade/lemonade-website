<?php

declare(strict_types=1);

use App\Frontend\Page\ArticleSection;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var array<string, ArticleSection> $sections
 */
?>
<?php foreach ($sections as $anchor => $part): ?>
    <a href="#<?= e($anchor) ?>"><?= e($part->getTitle()) ?></a>
<?php endforeach; ?>
