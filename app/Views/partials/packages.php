<?php

declare(strict_types=1);

use App\Ecosystem\PackageInfo;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var list<PackageInfo> $packages
 * @var array<string, string> $tags
 * @var bool|null $withListMicrodata
 */
$withListMicrodata ??= false;
?>
<?php foreach ($packages as $position => $package):
    $key = $package->getId();
    ?>
    <?= $this->partial('partials.catalog-item', [
        'title' => $navigation->title($key),
        'description' => $navigation->description($key),
        'url' => $navigation->urls->path($key),
        'catalogId' => $key,
        'find' => $tags[$key],
        'package' => $package->getComposerName(),
        'listPosition' => $withListMicrodata ? $position + 1 : null,
    ]) ?>
<?php endforeach; ?>
