<?php
if (!defined('ABSPATH')) { exit; }

add_action('rest_api_init', function () {
    register_rest_route('baolog/v1', '/tougao', [
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => function (WP_REST_Request $request) {
            if (isset($_COOKIE['tougao']) && (time() - (int) $_COOKIE['tougao']) < 120) {
                return new WP_Error('too_fast', '您投稿也太勤快了吧，先歇会儿，2分钟后再来投稿吧！', ['status' => 429]);
            }
            $name = sanitize_text_field($request->get_param('name'));
            $email = sanitize_email($request->get_param('email'));
            $site = esc_url_raw($request->get_param('site'));
            $title = sanitize_text_field($request->get_param('title'));
            $tags = sanitize_text_field($request->get_param('tags'));
            $content = wp_kses_post($request->get_param('content'));
            $cat = (int) $request->get_param('cat');
            $err = function ($m) { return new WP_Error('invalid', $m, ['status' => 422]); };
            if (!$name || mb_strlen($name, 'UTF-8') > 20) return $err('昵称必须填写，且长度不得超过20个字');
            if (mb_strlen($title, 'UTF-8') < 6 || mb_strlen($title, 'UTF-8') > 50) return $err('文章标题必须填写，长度6到50个字之间');
            if (!is_email($email)) return $err('Email必须填写，必须符合Email格式');
            if (mb_strlen(wp_strip_all_tags($content), 'UTF-8') < 50 || mb_strlen(wp_strip_all_tags($content), 'UTF-8') > 1000) return $err('内容必须填写，50到1000个字之间');
            global $wpdb;
            if ($wpdb->get_var($wpdb->prepare("SELECT post_title FROM $wpdb->posts WHERE post_title = %s LIMIT 1", $title))) {
                return $err('发现重复文章，你已经发表过了，或者存在该文章');
            }
            $author = $site ? '<a href="' . esc_url($site) . '" target="_blank" rel="nofollow">' . esc_html($name) . '</a>' : esc_html($name);
            $post_id = wp_insert_post([
                'post_title' => $title,
                'post_content' => $content . '<p>感谢: ' . $author . ' 投稿。</p>',
                'post_status' => 'pending',
                'post_category' => $cat ? [$cat] : [],
                'tags_input' => $tags ? explode(',', $tags) : [],
            ], true);
            if (is_wp_error($post_id)) return $err($post_id->get_error_message());
            setcookie('tougao', time(), time() + 120, '/');
            return ['submitted' => true, 'message' => '投稿成功，审核后发布'];
        },
    ]);
});
