<?php

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

?>

<div class="table-editor">
    <button class="add-btn sdl-btn"><?php esc_html_e('Add Download', 'simple-downloads-list'); ?></button>
    <table id="data-table">
        <thead>
            <tr>
                <th style="width: 200px"><?php esc_html_e('Name', 'simple-downloads-list'); ?></th>
                <th style="width: auto"><?php esc_html_e('Description', 'simple-downloads-list'); ?></th>
                <th style="width: 10%"><?php esc_html_e('Category', 'simple-downloads-list'); ?></th>
                <th style="width: 15%"><?php esc_html_e('Download', 'simple-downloads-list'); ?></th>
                <th style="width: 230px"><?php esc_html_e('Actions', 'simple-downloads-list'); ?></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <div class="popupOverlay" style="display: none;">
        <div class="popupBox">
            <h2 class="popup-title">Popup Title</h2>
            <p class="popup-subtitle">This is a simple popup message.</p>
            <form>
                <input type="hidden" id="id" name="id">

                <label for="name"><?php esc_html_e('Name', 'simple-downloads-list'); ?>:</label>
                <input type="text" id="name" name="name" required>

                <label for="description"><?php esc_html_e('Description', 'simple-downloads-list'); ?>:</label>
                <textarea id="description" name="description"></textarea>

                <label for="category"><?php esc_html_e('Category', 'simple-downloads-list'); ?>:</label>
                <input type="text" id="category" name="category">

                <div class="download-selection">
                    <div class="input">
                        <label for="download"><?php esc_html_e('Download link', 'simple-downloads-list'); ?>:</label>
                        <input type="url" id="download" name="download" required>
                    </div>
                    <span class="gallery-picker"><?php esc_html_e('Select', 'simple-downloads-list'); ?></span>
                </div>
            </form>
            <div class="popup-actions">
                <button class="cancel-btn sdl-btn"><?php esc_html_e('Cancel', 'simple-downloads-list'); ?></button>
                <button class="save-btn sdl-btn"><?php esc_html_e('Save', 'simple-downloads-list'); ?></button>
            </div>
        </div>
    </div>
</div>