<?php

declare(strict_types=1);

use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var array<string, mixed> $demo
 */

$labels = is_array($demo['labels'] ?? null) ? $demo['labels'] : [];
$label = static fn(string $key): string => is_string($labels[$key] ?? null) ? $labels[$key] : $key;
$json = json_encode($demo, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
?>
<div class="email-demo reading" data-email-demo data-endpoint="<?= e($this->url('email-demo.render')) ?>">
    <script type="application/json" data-email-demo-state><?= $json ?></script>

    <div class="row">
        <aside class="col-lg-3 email-demo-controls" aria-label="<?= e($label('templates')) ?>">
            <div class="book">
                <div class="side-heading"><?= e($label('templates')) ?></div>
                <nav class="email-demo-examples" data-example-list></nav>
            </div>
        </aside>

        <article class="col-lg-9 col-xl-8 offset-xl-1 email-demo-content">
            <div class="email-demo-output">
                <div class="email-demo-preview" data-email-preview data-preview-title="<?= e($label('preview')) ?>"></div>
            </div>
            <div class="demo-note email-demo-status" role="status" aria-live="polite" data-status></div>
        </article>
    </div>
</div>
