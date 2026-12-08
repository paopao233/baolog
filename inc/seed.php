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
add_action('rest_api_init', function () {
    register_rest_route('baolog/v1', '/seed-debug', [
        'methods' => 'GET', 'permission_callback' => '__return_true',
        'callback' => function () {
            $counts = wp_count_posts();
            $all = get_posts(['post_status' => 'any', 'posts_per_page' => 5, 'orderby' => 'ID', 'order' => 'DESC']);
            $test = wp_insert_post(['post_title' => '京东年货节预热：家电每满 300 减 50，可叠加国家补贴', 'post_content' => '<p>x</p>', 'post_status' => 'publish', 'tags_input' => ['京东'], 'post_date' => wp_date('Y-m-d H:i:s', time() - 3600)], true);
            return ['test' => is_wp_error($test) ? $test->get_error_message() : $test, 'existing' => get_page_by_title('京东年货节预热：家电每满 300 减 50，可叠加国家补贴', OBJECT, 'post'), 'counts' => $counts, 'latest' => array_map(fn($p) => [$p->ID, $p->post_status, $p->post_date, $p->post_title], $all)];
        },
    ]);
});
