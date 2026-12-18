<?php

declare(strict_types=1);

use App\Frontend\SiteSettings;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var string|null $class
 */
$class ??= 'nav-link git d-flex align-items-center gap-2';
?>
<a class="<?= e($class) ?>" href="<?= e(SiteSettings::GITHUB_REPOSITORY) ?>"><svg viewBox="0 0 24 24" fill="currentColor" width="21" height="21" aria-hidden="true"><path d="M12 .5a12 12 0 0 0-3.8 23.38c.6.1.82-.26.82-.57v-2.23c-3.34.72-4.04-1.42-4.04-1.42-.55-1.39-1.34-1.76-1.34-1.76-1.09-.75.08-.73.08-.73 1.21.08 1.85 1.24 1.85 1.24 1.08 1.85 2.82 1.32 3.5 1 .11-.78.43-1.32.77-1.62-2.66-.3-5.46-1.33-5.46-5.93 0-1.31.47-2.38 1.24-3.22-.12-.31-.54-1.52.12-3.18 0 0 1-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.29-1.55 3.3-1.23 3.3-1.23.65 1.66.24 2.87.12 3.18a4.63 4.63 0 0 1 1.24 3.22c0 4.61-2.81 5.62-5.48 5.92.43.38.81 1.11.81 2.23v3.3c0 .31.22.68.83.57A12 12 0 0 0 12 .5Z"/></svg>GitHub</a>
