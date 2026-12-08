<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Copyright 2021, https://github.com/paopao233
 * All right reserved.
 *
 * @author parklot
 * @date 2021-8月-9日 20:29
 * @license GPL v3 LICENSE
 */
define('THEME_NAME', 'BaoLog');
define('THEME_VERSIONNAME', '0.4.3');
define('THEME_DOWNURL', 'https://www.guluqiu.cc');

include(get_template_directory() . '/inc/functions.php');
require_once dirname(__FILE__) . '/framework/baolog-framework.php';

/**
 * functions
 */

// 获取后台选项配置
function _lot($name, $default = false)
{
    $option_name = 'baolog_framework';

    // Get option settings from database
    $options = get_option($option_name);

    // Return specific option
    if (isset($options[$name])) {
        return $options[$name];
    }

    return $default;
}

//获取后台主题选项参数
$options = get_option('baolog_framework');

//禁用5.0编辑器
$is_gutenberg = $options['baolog-gutenberg'];
if ($is_gutenberg == 1) {
    add_filter('use_block_editor_for_post_type', '__return_false');
    remove_action('wp_enqueue_scripts', 'wp_common_block_scripts_and_styles');
}

//禁用文章自动保存功能
$is_autosave = $options['baolog-posts-autosave'];
if ($is_autosave == 1) {
    add_action('wp_print_scripts', 'fanly_no_autosave');
    function fanly_no_autosave()
    {
        wp_deregister_script('autosave');
    }
}

//禁用WordPress修订版本
$is_revisions_to_keep = $options['baolog-posts-revisions-to-keep'];
if ($is_revisions_to_keep == 1) {
    add_filter('wp_revisions_to_keep', 'fanly_wp_revisions_to_keep', 10, 2);
    function fanly_wp_revisions_to_keep($num, $post)
    {
        return 0;
    }
}



require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/like.php';
require_once get_template_directory() . '/inc/extras.php';
require_once get_template_directory() . '/inc/comments.php';
require_once get_template_directory() . '/inc/auth.php';
require_once get_template_directory() . '/inc/footer.php';

require_once get_template_directory() . '/inc/assets.php';
require_once get_template_directory() . '/inc/rest/posts.php';
require_once get_template_directory() . '/inc/rest/comments.php';
require_once get_template_directory() . '/inc/rest/auth.php';
require_once get_template_directory() . '/inc/rest/tougao.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/rest/favorites.php';
