<?php

declare(strict_types=1);

use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var array<string, string> $labels
 */
?>
<div class="failure-example">
    <div class="runtime-switch" role="group" aria-label="<?= e($labels['aria_label']) ?>" hidden>
        <button type="button" aria-pressed="true" data-runtime="web" aria-controls="chyba-web"><?= e($labels['web']) ?></button>
        <button type="button" aria-pressed="false" data-runtime="api" aria-controls="chyba-api"><?= e($labels['api']) ?></button>
        <button type="button" aria-pressed="false" data-runtime="cli" aria-controls="chyba-cli"><?= e($labels['cli']) ?></button>
        <button type="button" aria-pressed="false" data-runtime="queue" aria-controls="chyba-fronta"><?= e($labels['queue']) ?></button>
    </div>
    <div aria-live="polite">
        <div id="chyba-web" data-panel="web">
            <h3><?= e($labels['web_title']) ?></h3>
            <p><?= $labels['web_html'] ?></p>
        </div>
        <div id="chyba-api" data-panel="api">
            <h3><?= e($labels['api_title']) ?></h3>
            <p><?= $labels['api_html'] ?></p>
        </div>
        <div id="chyba-cli" data-panel="cli">
            <h3><?= e($labels['cli_title']) ?></h3>
            <p><?= $labels['cli_html'] ?></p>
        </div>
        <div id="chyba-fronta" data-panel="queue">
            <h3><?= e($labels['queue_title']) ?></h3>
            <p><?= $labels['queue_html'] ?></p>
            <p><?= e($labels['queue_retry']) ?></p>
        </div>
    </div>
</div>
