<?php
if (!defined('ABSPATH')) { exit; }

add_action('rest_api_init', function () {
    register_rest_route('baolog/v1', '/auth/login', [
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => function (WP_REST_Request $request) {
            $user = wp_signon([
                'user_login' => sanitize_text_field($request->get_param('username')),
                'user_password' => (string) $request->get_param('password'),
                'remember' => true,
            ], is_ssl());
            if (is_wp_error($user)) {
                return new WP_Error('login_failed', '用户名或密码错误', ['status' => 401]);
            }
            wp_set_current_user($user->ID);
            wp_set_auth_cookie($user->ID, true, is_ssl());
            return ['loggedin' => true, 'message' => '登录成功', 'redirect' => home_url('/')];
        },
    ]);
    register_rest_route('baolog/v1', '/auth/register', [
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => function (WP_REST_Request $request) {
            if (!get_option('users_can_register')) {
                return new WP_Error('closed', '本站未开放注册', ['status' => 403]);
            }
            $name = sanitize_text_field($request->get_param('username'));
            $email = sanitize_email($request->get_param('email'));
            $password = (string) $request->get_param('password');
            $confirm = (string) $request->get_param('confirm');
            if (!preg_match('~^[a-zA-Z0-9_-]{4,16}$~', $name)) {
                return new WP_Error('invalid', '用户名需 4-16 位字母、数字、下划线或减号', ['status' => 422]);
            }
            if (!is_email($email)) {
                return new WP_Error('invalid', '邮箱格式不正确', ['status' => 422]);
            }
            if ($password !== $confirm) {
                return new WP_Error('invalid', '两次密码不一致', ['status' => 422]);
            }
            if (!preg_match('~^(?=.*[0-9])(?=.*[a-zA-Z])[a-zA-Z0-9]{6,20}$~', $password)) {
                return new WP_Error('invalid', '密码需 6-20 位且包含字母和数字', ['status' => 422]);
            }
            $user_id = wp_insert_user([
                'user_login' => $name,
                'user_email' => $email,
                'user_pass' => $password,
                'display_name' => $name,
                'role' => get_option('default_role'),
            ]);
            if (is_wp_error($user_id)) {
                return new WP_Error('failed', $user_id->get_error_message(), ['status' => 422]);
            }
            return ['registered' => true, 'message' => '注册成功，请登录'];
        },
    ]);
});
