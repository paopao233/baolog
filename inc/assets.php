<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load the Vite-built Vue bundle (assets/dist) when present.
 * In release zips / CI deploys the bundle is built ahead of time;
 * the PHP host never needs Node.
 */
add_action('wp_enqueue_scripts', function () {
    $manifest_path = get_template_directory() . '/assets/dist/.vite/manifest.json';
    if (!file_exists($manifest_path)) {
        return;
    }
    $manifest = json_decode(file_get_contents($manifest_path), true);
    $entry = $manifest['src/main.ts'] ?? null;
    if (!$entry || empty($entry['file'])) {
        return;
    }
    $dist_uri = get_template_directory_uri() . '/assets/dist/';
    if (!empty($entry['css'])) {
        foreach ($entry['css'] as $i => $css) {
            wp_enqueue_style('baolog-vue-' . $i, $dist_uri . $css, [], THEME_VERSIONNAME);
        }
    }
    wp_enqueue_script('baolog-vue', $dist_uri . $entry['file'], [], THEME_VERSIONNAME, true);
    wp_localize_script('baolog-vue', 'baolog', [
        'nonce' => wp_create_nonce('wp_rest'),
        'restUrl' => esc_url_raw(rest_url('baolog/v1/')),
    ]);
});
