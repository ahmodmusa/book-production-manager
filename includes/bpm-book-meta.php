<?php
// Adds 'Pages' custom field to Books CPT
add_action('add_meta_boxes', function() {
    add_meta_box(
        'bpm_book_pages',
        __('Pages', 'book-production-manager'),
        function($post) {
            $value = get_post_meta($post->ID, '_bpm_book_pages', true);
            echo '<label for="bpm_book_pages">' . esc_html__('Number of Pages', 'book-production-manager') . '</label> ';
            echo '<input type="number" id="bpm_book_pages" name="bpm_book_pages" value="' . esc_attr($value) . '" min="1" style="width: 100px;" />';
        },
        'bpm_book',
        'side'
    );
});
// Save Pages meta
add_action('save_post_bpm_book', function($post_id) {
    if (isset($_POST['bpm_book_pages'])) {
        update_post_meta($post_id, '_bpm_book_pages', intval($_POST['bpm_book_pages']));
    }
});
