<?php

declare(strict_types=1);

/** @var array<string, string> $text */
?>
<div class="publication-demo" id="catalog-demo" hidden>
    <div class="row gy-4">
        <div class="col-lg-4">
            <h3 id="field-heading"><?= e($text['field_heading_h3']) ?></h3>
            <div id="field-options" role="group" aria-labelledby="field-heading">
            </div>
            <details id="add-field">
                <summary><?= e($text['add_field_summary']) ?></summary>
                <form id="field-form" autocomplete="off">
                    <label for="field-name"><?= e($text['field_form_label']) ?></label>
                    <input id="field-name" class="form-control" required maxlength="32" placeholder="<?= e($text['field_form_placeholder']) ?>">
                    <label for="field-type"><?= e($text['field_form_label_2']) ?></label>
                    <select id="field-type" class="form-select">
                        <option value="integer"><?= e($text['field_form_option']) ?></option>
                        <option value="text">Text</option>
                        <option value="boolean"><?= e($text['field_form_option_2']) ?></option>
                        <option value="date"><?= e($text['field_form_option_3']) ?></option>
                    </select>
                    <button type="submit" class="btn btn-primary"><?= e($text['field_form_button']) ?></button>
                </form>
            </details>
        </div>
        <div class="col-lg-7 offset-lg-1">
            <h3 id="editor-heading"><?= e($text['editor_heading_h3']) ?></h3>
            <div class="row gy-3" id="book-editor" role="group" aria-labelledby="editor-heading">
            </div>
        </div>
    </div>
    <div class="grid-header">
        <h3 id="books-heading"><?= e($text['modul_h3']) ?></h3>
        <select hidden class="form-select" id="publisher-filter" aria-label="<?= e($text['modul_aria_label']) ?>"></select>
    </div>
    <div id="book-scroll" role="region" aria-labelledby="books-heading" tabindex="0">
        <table aria-labelledby="books-heading" id="book-table">
            <thead></thead>
            <tbody>
            </tbody>
        </table>
    </div>
    <div class="demo-meta">
        <span><?= e($text['modul_span']) ?></span>
        <button id="demo-reset" type="button"><?= e($text['modul_button']) ?></button>
    </div>
    <div class="visually-hidden" role="status" id="catalog-message">
    </div>
</div>
<noscript>
    <p><?= e($text['modul_paragraph']) ?></p>
</noscript>
