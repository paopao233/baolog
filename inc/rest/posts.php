<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * REST: POST /wp-json/baolog/v1/posts/{id}/like
 * Toggles a like, reusing the legacy specs_zan meta + cookie so
 * existing counts and visitor state carry over.
 */
add_action('rest_api_init', function () {
    register_rest_route('baolog/v1', '/posts/(?P<id>\d+)/like', [
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => function (WP_REST_Request $request) {
            $id = (int) $request['id'];
            if (!get_post($id)) {
                return new WP_Error('not_found', 'Post not found', ['status' => 404]);
            }
            $count = (int) get_post_meta($id, 'specs_zan', true);
            $cookie = 'specs_zan_' . $id;
            $liked = isset($_COOKIE[$cookie]);
            $domain = ($_SERVER['HTTP_HOST'] !== 'localhost') ? $_SERVER['HTTP_HOST'] : false;
            if ($liked) {
                $count = max(0, $count - 1);
                setcookie($cookie, '', time() - 3600, '/', $domain, false);
            } else {
                $count++;
                setcookie($cookie, $id, time() + 99999999, '/', $domain, false);
            }
            update_post_meta($id, 'specs_zan', $count);
            return ['liked' => !$liked, 'count' => $count];
        },
    ]);
});
