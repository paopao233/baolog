<?php
if (!defined('ABSPATH')) {
    exit;
}

//[推荐]WP-China-Yes 镜像源 https://gravatar.wp-china-yes.net/avatar/
//[推荐]极客族 https://sdn.geekzu.org/avatar/
function baolog_get_avatar($avatar)
{
    $avatar = str_replace(array("www.gravatar.com", "0.gravatar.com", "1.gravatar.com", "2.gravatar.com", "secure.gravatar.com"),
        "dn-qiniu-avatar.qbox.me", $avatar);
    return $avatar;
}

add_filter('get_avatar', 'baolog_get_avatar', 10, 3);


/**
 * 获取阅读数最多的文章： $day代表几天前的文章 比如-1day是一天内
 * 只返回前15条
 */
function baolog_get_most_viewed($limit, $day)
{

    $options = get_option('baolog_framework');
    $is_blank = $options['baolog-posts-blank'];
    $target = '_self';
    $args = array(
        'posts_per_page' => $limit,
        'order' => 'DESC',
        'post_status' => 'publish',
        'orderby' => 'meta_value_num',
        'meta_key' => 'views',
        'date_query' => array(
            array(
                'after' => '-' . $day . 'day',
            )
        ),
    );

    $str = implode('&', $args);
    if ($day == 1) {
        $postlist = wp_cache_get('day_hot_post_' . md5($str), 'baolog');
        if (false === $postlist) {
            $postlist = get_posts($args);
            wp_cache_set('day_hot_post_' . md5($str), $postlist, 'baolog', 86400);
        }
    } else if ($day == 7) {
        $postlist = wp_cache_get('week_hot_post_' . md5($str), 'baolog');
        if (false === $postlist) {
            $postlist = get_posts($args);
            wp_cache_set('week_hot_post_' . md5($str), $postlist, 'baolog', 86400);
        }
    }

    if ($postlist != null) {
        echo '<ul class="mt-3 divide-y divide-gray-100">';
        foreach ($postlist as $post) {
            echo '<li class="py-3 flex items-start justify-between gap-4">
                 <div class="break-all">
                            <h2 class="text-base font-normal"><a class="mr-1 text-gray-800 hover:text-blue-500" href="' . get_permalink($post->ID) . '" target="' . $target . '"  rel="bookmark"  
                            title="' . $post->post_title . '">' . wp_trim_words($post->post_title, 25) . '</a></h2>';
            //标签

            echo get_the_tag_list('', '', '', $post->ID);

            echo '</div>';
            //日期
            echo '<span class="text-gray-400 text-sm shrink-0">'
                . date('Y-m-d H:i', strtotime($post->post_date)) .
                '</span></li>';

        }
        echo '</ul>';
    } else {
        echo '<h5 class="mt-5" style="text-align: center;">没有查询到该模块的文章哦~ </h5>';
    }

    wp_reset_postdata();//
}

// 关闭顶部管理员登录工具
add_filter('show_admin_bar', '__return_false');

// 修改后台底部信息
function footerText () {
	return '感谢使用<a href="https://cn.wordpress.org/">WordPress</a>进行创作。当前使用<a href="https://github.com/paopao233/baolog">'.THEME_NAME.'</a>主题，版本为V'.THEME_VERSIONNAME.'。官方博客：<a href="'.THEME_DOWNURL.'">线报主题</a>';
}
add_filter('admin_footer_text', 'footerText', 9999);

// 页面链接添加html后缀(需要后台链接中开启伪静态才可以
function html_page_permalink()
{
    global $wp_rewrite;
    if (!strpos($wp_rewrite->get_page_permastruct(), '.html')) {
        $wp_rewrite->page_structure = $wp_rewrite->page_structure . '.html';
    }
}

add_action('init', 'html_page_permalink', -1);


//获取首页文章 包括置顶文章
//https://wordpress.stackexchange.com/questions/104127/display-all-sticky-post-before-regular-post/104136
function balolog_get_the_posts()
{
    $today = date('Y-m-d');
    $options = get_option('baolog_framework');
    $is_blank = $options['baolog-posts-blank'];//跳转方式
    $is_open_posts_today = $options['baolog-home-todayUpdate'];//今日更新
    $target = '_self';
    if ($is_blank == 1) {
        $target = '_blank';
    }

    //加入了一个判断 解决了显示两次置顶文章的问题
    while (have_posts()) {
        the_post();
        echo '<li class="py-3 flex items-start justify-between gap-4">
                            <div class="break-all">
                                <h2>';
        if (($today == get_the_time('Y-m-d')) && !$is_open_posts_today) echo '<span class="font-bold text-red-500">[&nbsp;今日更新&nbsp;]&nbsp;</span>';
        if (is_sticky()) echo '<span class="font-bold">[&nbsp;置顶&nbsp;]&nbsp;</span>';
        echo '<a class="mr-1 text-gray-800 hover:text-blue-500" href="';
        the_permalink();
        echo '"title="';
        the_title();
        echo '" target="' . $target . '"rel="bookmark">';
        if (is_sticky()) echo '<span class="huux_thread_hlight_style1">';
        echo wp_trim_words(get_the_title(), 25);//限制标题字数
        echo '</a></h2>';
        the_tags('', '', '');
        echo '</div><span class="text-gray-400 text-sm shrink-0" style="';
        if (($today == get_the_time('Y-m-d')) && !$is_open_posts_today) echo 'color:red !important;';
        echo '">';
        the_time('Y-m-d H:i');
        echo '</span></li>';
    }
}

