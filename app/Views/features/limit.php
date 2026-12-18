<?php

declare(strict_types=1);

use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var array<string, string> $labels
 */
?>
<div class="feature-demo" id="limit-demo" role="group" aria-labelledby="limit-title" hidden>
    <h3 id="limit-title"><?= e($labels['limit_title']) ?></h3>
    <p><?= e($labels['description']) ?></p>
    <div class="demo-settings">
        <label><?= e($labels['limit_max']) ?> <select class="form-select" id="limit-max">
                <option>2</option>
                <option selected>3</option>
                <option>5</option>
                <option>10</option></select></label>
        <label><?= e($labels['limit_seconds']) ?> <select class="form-select" id="limit-seconds">
                <option value="5">5 s</option>
                <option value="15" selected>15 s</option>
                <option value="30">30 s</option>
                <option value="60">60 s</option></select></label>
        <div class="demo-actions">
            <button class="btn btn-primary" id="limit-series" type="button"><?= e($labels['limit_series']) ?></button>
            <button class="demo-reset" id="limit-action" type="button"><?= e($labels['limit_action']) ?></button>
            <button type="button" class="demo-reset" id="limit-reset"><?= e($labels['limit_reset']) ?></button>
        </div>
    </div>
    <div class="demo-readout">
        <span id="limit-left"></span><strong id="limit-clock"></strong>
    </div>
    <div id="limit-track" class="chunk-track" aria-hidden="true">
    </div>
    <div class="demo-note" id="limit-status" role="status">
    </div>
    <ol id="limit-log" aria-label="<?= e($labels['aria_label']) ?>">
    </ol>
</div>
