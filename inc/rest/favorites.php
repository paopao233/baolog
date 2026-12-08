<?php
if (!defined('ABSPATH')) { exit; }

add_action('rest_api_init', function () {
    $auth = function () { return is_user_logged_in(); };
    register_rest_route('baolog/v1', '/favorites/(?P<id>\d+)', [
        ['methods' => 'GET', 'permission_callback' => $auth, 'callback' => function ($r) {
            $favs = (array) get_user_meta(get_current_user_id(), 'baolog_favorites', true);
            return ['favorited' => in_array((int) $r['id'], $favs, true)];
        }],
        ['methods' => 'POST', 'permission_callback' => $auth, 'callback' => function ($r) {
            $uid = get_current_user_id(); $id = (int) $r['id'];
            $favs = (array) get_user_meta($uid, 'baolog_favorites', true);
            if (in_array($id, $favs, true)) { $favs = array_values(array_diff($favs, [$id])); $on = false; }
            else { $favs[] = $id; $on = true; }
            update_user_meta($uid, 'baolog_favorites', $favs);
            return ['favorited' => $on];
        }],
    ]);
    register_rest_route('baolog/v1', '/me/(?P<kind>favorites|posts|comments)', [
        'methods' => 'GET', 'permission_callback' => $auth, 'callback' => function ($r) {
            $uid = get_current_user_id(); $out = [];
            if ($r['kind'] === 'comments') {
                foreach (get_comments(['user_id' => $uid, 'number' => 50]) as $c) {
                    $out[] = ['id' => (int) $c->comment_ID, 'title' => get_the_title($c->comment_post_ID),
                        'link' => get_comment_link($c), 'date' => $c->comment_date,
                        'excerpt' => wp_trim_words($c->comment_content, 30)];
                }
                return $out;
            }
            $args = ['posts_per_page' => 50, 'post_status' => ['publish', 'pending']];
            if ($r['kind'] === 'favorites') {
                $favs = (array) get_user_meta($uid, 'baolog_favorites', true);
                if (!$favs) return [];
                $args['post__in'] = $favs; $args['orderby'] = 'post__in'; $args['post_status'] = 'publish';
            } else { $args['author'] = $uid; }
            foreach (get_posts($args) as $p) {
                $out[] = ['id' => $p->ID, 'title' => $p->post_title, 'link' => get_permalink($p),
                    'date' => get_the_date('Y-m-d', $p), 'excerpt' => ''];
            }
            return $out;
        },
    ]);
});
