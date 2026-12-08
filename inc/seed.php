<?php
if (!defined('ABSPATH')) { exit; }
add_action('wp_loaded', function () {
    if (get_option('baolog_seeded_v6')) return;
    $future = get_posts(['post_status' => 'future', 'posts_per_page' => -1]);
    foreach ($future as $i => $p) {
        wp_update_post([
            'ID' => $p->ID,
            'post_status' => 'publish',
            'post_date' => wp_date('Y-m-d H:i:s', time() - ($i + 1) * 3600 * 5),
            'post_date_gmt' => gmdate('Y-m-d H:i:s', time() - ($i + 1) * 3600 * 5),
        ]);
    }
    update_option('baolog_seeded_v6', 1);
});
