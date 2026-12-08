<?php
if (!defined('ABSPATH')) {
    exit;
}

// 登录页面 ajax登录
//https://gist.github.com/cristianstan/10273612
function ajax_login_init()
{

    wp_register_script('ajax-login-script', get_template_directory_uri() . '/assets/js/ajax-login-script.js');
    // wp_enqueue_script('ajax-login-script');

    wp_localize_script('ajax-login-script', 'ajax_login_object', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'redirecturl' => home_url(),
        'loadingmessage' => __('Sending user info, please wait...')
    ));

    // Enable the user with no privileges to run ajax_login() in AJAX
    add_action('wp_ajax_nopriv_ajaxlogin', 'ajax_login');
}

// Execute the action only if the user isn't logged in
if (!is_user_logged_in()) {
    add_action('init', 'ajax_login_init');
}


function ajax_login()
{

    // First check the nonce, if it fails the function will break
    check_ajax_referer('ajax-login-nonce', 'security');

    // Nonce is checked, get the POST data and sign user on
    $info = array();
    $info['user_login'] = $_POST['username'];
    $info['user_password'] = $_POST['password'];
    $info['remember'] = true;

    $user_signon = wp_signon($info, false);
    if (!is_wp_error($user_signon)) {
        wp_set_current_user($user_signon->ID);
        wp_set_auth_cookie($user_signon->ID);
        echo json_encode(array('loggedin' => true, 'message' => __('login success '),
            'portal' => __("/wp-admin/")));
    } else {
        echo json_encode(array('loggedin' => false, 'message' => __('login fail')));
    }

    die();
}

//注册
//https://gist.github.com/vishalbasnet23/1937b45be0ea73784cc5
add_action('wp_ajax_register_user_front_end', 'register_user_front_end', 0);
add_action('wp_ajax_nopriv_register_user_front_end', 'register_user_front_end');
function register_user_front_end()
{
    //注册环节
    $is_allow_sign_up = get_option('users_can_register');
    if ($is_allow_sign_up) {
        //用户提交的数据
        $new_user_name = stripcslashes($_POST['new_user_name']);
        $new_user_email = stripcslashes($_POST['new_user_email']);
        $new_user_password = $_POST['new_user_password'];
        $new_user_confirm_password = $_POST['new_user_confirm_password'];
        $user_nice_name = strtolower($_POST['new_user_email']);

        //校验邮箱是否正确
        $emailIsMatched = preg_match('~\w+([-+.]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*~', $new_user_email);
        if ($emailIsMatched !== 1) {
            $notice_key = 'The email format is incorrect';
            echo json_encode(array('status' => false, 'message' => $notice_key));
            die;
        }

        //校验用户名 4到16位（字母，数字，下划线，减号）
        $usernameMatched = preg_match('~^[a-zA-Z0-9_-]{4,16}$~', $new_user_name);
        if ($usernameMatched !== 1) {
            $notice_key = 'The username format is incorrect';
            echo json_encode(array('status' => false, 'message' => $notice_key));
            die;
        }

        //判断用户密码是否两次都一样
        if ($new_user_password !== $new_user_confirm_password) {
            $notice_key = 'The two passwords are inconsistent';
            echo json_encode(array('status' => false, 'message' => $notice_key));
            die;
        }


        //判断用户密码强度 6到20位字符必须包含字母和数字
        $passwordIsMatched = preg_match('~^(?=.*[0-9])(?=.*[a-zA-Z])([a-zA-Z0-9]{6,20})$~', $new_user_password);
        if ($passwordIsMatched !== 1) {
            $notice_key = 'The password format is incorrect';
            echo json_encode(array('status' => false, 'message' => $notice_key));
            die;
        }

        $user_data = array(
            'user_login' => $new_user_name,
            'user_email' => $new_user_email,
            'user_pass' => $new_user_password,
            'user_nicename' => $user_nice_name,
            'display_name' => $new_user_name,
            //默认角色
            'role' => get_option('default_role'),
        );
        $user_id = wp_insert_user($user_data);
        if (!is_wp_error($user_id)) {
            $notice_key = 'we have Created an account for you.';
            echo json_encode(array('status' => true, 'message' => $notice_key));
        } else {
            if (isset($user_id->errors['empty_user_login'])) {
                $notice_key = 'User Name and Email are mandatory';
                echo json_encode(array('status' => false, 'message' => $notice_key));
            } elseif (isset($user_id->errors['existing_user_login'])) {
                $notice_key = 'User name already exixts.';
                echo json_encode(array('status' => false, 'message' => $notice_key));
            } else {
                $notice_key = 'Error Occured please fill up the sign up form carefully.';
                echo json_encode(array('status' => false, 'message' => $notice_key));
            }
        }
    } else {
        $notice_key = 'not allow everyone to sign up';
        echo json_encode(array('status' => false, 'message' => $notice_key));
    }
    die;
}

