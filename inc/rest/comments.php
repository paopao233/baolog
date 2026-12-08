<?php
if (!defined('ABSPATH')) { exit; }

add_action('rest_api_init', function () {
    register_rest_route('baolog/v1', '/posts/(?P<id>\d+)/comments', [
        [
            'methods' => 'GET',
            'permission_callback' => '__return_true',
            'callback' => function (WP_REST_Request $request) {
                $post_id = (int) $request['id'];
                $comments = get_comments(['post_id' => $post_id, 'status' => 'approve', 'order' => 'ASC']);
                $format = function ($c) {
                    return [
                        'id' => (int) $c->comment_ID,
                        'parent' => (int) $c->comment_parent,
                        'author' => $c->comment_author,
                        'avatar' => get_avatar_url($c, ['size' => 64]),
                        'date' => $c->comment_date,
                        'content' => apply_filters('comment_text', $c->comment_content, $c),
                    ];
                };
                return ['comments' => array_map($format, $comments), 'count' => count($comments)];
            },
        ],
        [
            'methods' => 'POST',
            'permission_callback' => '__return_true',
            'callback' => function (WP_REST_Request $request) {
                $post_id = (int) $request['id'];
                $post = get_post($post_id);
                if (!$post || $post->comment_status === 'closed') {
                    return new WP_Error('comments_closed', '评论已关闭', ['status' => 403]);
                }
                $user = wp_get_current_user();
                $data = [
                    'comment_post_ID' => $post_id,
                    'comment_parent' => (int) $request->get_param('parent'),
                    'comment_content' => sanitize_textarea_field($request->get_param('content')),
                ];
                if ($user->ID) {
                    $data['user_id'] = $user->ID;
                    $data['comment_author'] = $user->display_name;
                    $data['comment_author_email'] = $user->user_email;
                } else {
                    if (get_option('comment_registration')) {
                        return new WP_Error('login_required', '请先登录再评论', ['status' => 401]);
                    }
                    $data['comment_author'] = sanitize_text_field($request->get_param('author'));
                    $data['comment_author_email'] = sanitize_email($request->get_param('email'));
                    $data['comment_author_url'] = esc_url_raw($request->get_param('url'));
                    if (!$data['comment_author'] || !is_email($data['comment_author_email'])) {
                        return new WP_Error('invalid', '昵称和有效 Email 必填', ['status' => 422]);
                    }
                }
                if (!$data['comment_content']) {
                    return new WP_Error('invalid', '评论内容不能为空', ['status' => 422]);
                }
                $comment_id = wp_new_comment($data, true);
                if (is_wp_error($comment_id)) {
                    return new WP_Error('failed', $comment_id->get_error_message(), ['status' => 422]);
                }
                $comment = get_comment($comment_id);
                return [
                    'id' => (int) $comment_id,
                    'approved' => $comment->comment_approved === '1',
                    'message' => $comment->comment_approved === '1' ? '评论发表成功' : '评论已提交，审核后显示',
                ];
            },
        ],
    ]);
});
