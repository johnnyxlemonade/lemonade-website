<?php

declare(strict_types=1);

use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var array<string, string> $labels
 */
?>
<div class="feature-demo" id="upload-demo" role="group" aria-labelledby="upload-title" hidden>
    <h3 id="upload-title"><?= e($labels['upload_title']) ?></h3>
    <p><?= e($labels['description']) ?></p>
    <div class="demo-settings">
        <label><?= e($labels['upload_size']) ?> <select class="form-select" id="upload-size">
                <option value="5">5 MiB</option>
                <option value="12">12 MiB</option>
                <option value="25" selected>25 MiB</option>
                <option value="64">64 MiB</option>
                <option value="100">100 MiB</option></select></label>
        <div class="demo-actions">
            <button class="btn btn-primary" id="upload-action" type="button"><?= e($labels['upload_action']) ?></button>
            <button type="button" class="demo-reset" id="upload-reset"><?= e($labels['upload_reset']) ?></button>
        </div>
    </div>
    <div class="demo-readout">
        <span id="upload-count"></span><strong id="upload-bytes"></strong>
    </div>
    <div class="chunk-track" id="upload-track" role="progressbar" aria-label="<?= e($labels['aria_label']) ?>" aria-valuemin="0" aria-valuenow="0">
    </div>
    <div class="demo-note" id="upload-status" role="status">
    </div>
</div>
