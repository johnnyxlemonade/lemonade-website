<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var array<string, string> $projects
 */
?>
<option value="https://github.com/johnnyxlemonade/framework/issues">Lemonade Framework</option>
<?php foreach ($projects as $key => $url):
    ?>
    <option value="<?= e($url) ?>"><?= e($navigation->title($key)) ?></option>
<?php endforeach; ?>
