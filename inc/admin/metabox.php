<?php
/*
@Package Amna
Creating page metabox
*
*
*/

// Add custom field for transparent header as checkbox for page/post
//---------------------------------------------------------------

// Add custom field for transparent header as checkbox for page/post
//---------------------------------------------------------------

// 1. Add Meta Box
function amna_add_header_transparent_meta_box() {
    $screens = ['page', 'post']; // add CPT if needed

    foreach ($screens as $screen) {
        add_meta_box(
            'header_transparent_meta',
            'Header Settings',
            'amna_render_header_transparent_meta_box',
            $screen,
            'side',
            'high'
        );
    }
}
add_action('add_meta_boxes', 'amna_add_header_transparent_meta_box');


// 2. Render Meta Box
function amna_render_header_transparent_meta_box($post) {
    $value = get_post_meta($post->ID, '_header_transparent', true);

    // Nonce field for security
    wp_nonce_field('header_transparent_meta_nonce', 'header_transparent_meta_nonce');
    ?>
    <label>
        <input type="checkbox" name="header_transparent" value="1" <?php checked($value, '1'); ?> />
        Enable Transparent Header
    </label>
    <?php
}


// 3. Save Meta (FIXED for Elementor issue)
function amna_save_header_transparent_meta($post_id) {

    // Check nonce (only save when meta box is present)
    if (!isset($_POST['header_transparent_meta_nonce']) ||
        !wp_verify_nonce($_POST['header_transparent_meta_nonce'], 'header_transparent_meta_nonce')) {
        return;
    }

    // Prevent autosave overwriting
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Prevent Elementor / AJAX saves wiping value
    if (defined('DOING_AJAX') && DOING_AJAX) {
        return;
    }

    // Check user permission
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save or delete meta
    if (isset($_POST['header_transparent'])) {
        update_post_meta($post_id, '_header_transparent', '1');
    } else {
        delete_post_meta($post_id, '_header_transparent');
    }
}
add_action('save_post', 'amna_save_header_transparent_meta');


// 4. Add Body Class
function amna_add_transparent_header_class($classes) {
    if (is_singular()) {
        global $post;

        if ($post) {
            $value = get_post_meta($post->ID, '_header_transparent', true);

            if ($value === '1') {
                $classes[] = 'header-transparent';
            }
        }
    }
    return $classes;
}
add_filter('body_class', 'amna_add_transparent_header_class');