<?php
if (!defined('ABSPATH')) {
    exit;
}

//文章久未更新
//https://blog.csdn.net/spc007spc/article/details/105782968
function baolog_is_overdue()
{
    //获取是否开启此功能
    $options = get_option('baolog_framework');
    $is_open = $options['baolog-posts-update'];
    //获取文章时间
    $u_time = get_the_time('U');
    $u_modified_time = get_the_modified_time('U');

    $updated_date = date('Y-m-d H:i', $u_modified_time);
    //两个时间相减 等到了整天 算一天
    $days = date_diff(date_create(date('Ymd', $u_modified_time)), date_create(date('Ymd', time())));
    if ($is_open == 1) {
        if ($days->days >= 3) {
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">';
            echo '温馨提示：<br>本文最后更新时间<strong>';
            echo $updated_date;
            echo '</strong>，已超过<strong>';
            echo $days->days;
            echo '</strong>天没有更新，若内容或图片失效，请留言反馈。</div>';

        }
    }

}


//自定义底部代码 支持html 不支持javascript
function baolog_wp_footer_custom()
{
    $options = get_option('baolog_framework');
    $custom_footer = $options['baolog-footer-custom'];
    echo $custom_footer;
}

add_action('wp_footer', 'baolog_wp_footer_custom', 100);

//自定义统计代码
function baolog_wp_footer_analysis()
{
    $options = get_option('baolog_framework');
    $custom_footer = $options['baolog-footer-analysis'];
    echo $custom_footer;
}

add_action('wp_footer', 'baolog_wp_footer_analysis', 100);


/**
 *
 * 侧栏相关配置
 */
//检查是否需要关闭侧栏的app悬浮
function baolog_check_sidebar_switcher($option)
{
    $options = get_option('baolog_framework');
    $isCLose = $options[$option];

    if ($isCLose != 1) {
        echo "hide ";
    }
    echo $isCLose;
}



