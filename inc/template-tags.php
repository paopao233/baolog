<?php
if (!defined('ABSPATH')) {
    exit;
}

// add custom class to tag blog.guluqiu.cc 标签自定义类名
// 几个固定标签样式 京东、红包、淘宝、优惠券、放水、白菜、苏宁
function add_class_the_tags($html)
{
    $postid = get_the_ID();
    $tags = wp_get_post_tags($postid); //this is the adjustment, all the rest is bhlarsen
    $class = '<a class="badge badge-pill mr-1 tag ';
    $badge = array("badge-dark ", "badge-danger ", "badge-primary ", "badge-warning ", "badge-success ", "badge-secondary ", "badge-info ");
    if ($tags != null) {
        //这里是文章的id
        foreach ($tags as $tag) {
            $name = $tag->name;
            //同篇文章中的标签也会得到这个class名 不知道怎么解决
            switch ($name) {
                case "优惠券":
                {
                    $class .= $badge[0];
                    break;
                }
                case "京东":
                {
                    $class .= $badge[1];
                    break;
                }
                case "红包":
                {
                    $class .= $badge[2];
                    break;
                }
                case "淘宝":
                {
                    $class .= $badge[3];
                    break;
                }
                case "白菜":
                {
                    $class .= $badge[4];
                    break;
                }
                case "苏宁":
                {
                    $class .= $badge[5];
                    break;
                }
                case "放水":
                {
                    $class .= $badge[6];
                    break;
                }
                default:
                {
                    $class .= $badge[abs(crc32($tag_name ?? '')) % 7];
                    break;
                }
            }
            break;
        }
    } else {
        $class .= $badge[abs(crc32(strip_tags($html))) % 7];
    }
    $class .= '"';
    $html = str_replace("<a", $class, $html);
    return $html;
}

add_filter('the_tags', 'add_class_the_tags');


/**
 * 数字分页函数
 * 因为wordpress默认仅仅提供简单分页
 * 所以要实现数字分页，需要自定义函数
 * @Param int $range 数字分页的宽度
 * @Return string|empty        输出分页的HTML代码
 */
function baolog_pagenavi($page = '', $range = 4)
{
    $code = 'class="page-link"';
    global $paged, $wp_query;
    if (!$max_page) {
        if ($page == '') {
            $max_page = $wp_query->max_num_pages;
        } else {
            $max_page = $page;
        }
    }
    if ($max_page > 1) {
        if (!$paged) {
            $paged = 1;
        }

        //上一页
        echo "<li class='page-item'>";
        previous_posts_link('◀');
        echo "</li>";

        if ($paged != 1) {
            echo "<li class='page-item'>";
            echo "<a href='" . get_pagenum_link(1) . "' class='page-link' title='跳转到首页'>1...</a>";
            echo "</li>";
        }
        if ($max_page > $range) {
            //多页的是这个
            if ($paged < $range) {
                for ($i = 1; $i <= ($range + 1); $i++) {
                    //active link
                    if ($i == $paged) {
                        echo "<li class='page-item active'>";
                    } else {
                        //not active link
                        echo "<li class='page-item'>";
                    };
                    echo "<a href='" . get_pagenum_link($i) . "'";
                    echo " class='page-link'";
                    echo ">$i</a>";
                    echo "</li>";
                }
            } elseif ($paged >= ($max_page - ceil(($range / 2)))) {
                for ($i = $max_page - $range; $i <= $max_page; $i++) {
                    //active link
                    if ($i == $paged) {
                        echo "<li class='page-item active'>";
                    } else {
                        //not active link
                        echo "<li class='page-item'>";
                    };
                    echo "<a href='" . get_pagenum_link($i) . "'";
                    echo " class='page-link'";
                    echo ">$i</a>";
                    echo "</li>";
                }
            } elseif ($paged >= $range && $paged < ($max_page - ceil(($range / 2)))) {
                for ($i = ($paged - ceil($range / 2)); $i <= ($paged + ceil(($range / 2))); $i++) {
                    //active link
                    if ($i == $paged) {
                        echo "<li class='page-item active'>";
                    } else {
                        //not active link
                        echo "<li class='page-item'>";
                    };
                    echo "<a href='" . get_pagenum_link($i) . "'";
                    echo " class='page-link'";
                    echo ">$i</a>";
                    echo "</li>";
                }
            }

        } else {
            //几页的是这个 可能3
            for ($i = 1; $i <= $max_page; $i++) {
                //active link
                if ($i == $paged) {
                    echo "<li class='page-item active'>";
                } else {
                    //not active link
                    echo "<li class='page-item'>";
                };
                echo "<a href='" . get_pagenum_link($i) . "'";
                echo " class='page-link'";
                echo ">$i</a>";
                echo "</li>";
            }
        }

        if ($paged != $max_page && $max_page > $range + 1) {
            echo "<li class='page-item'>";
            echo "<a href='" . get_pagenum_link($max_page) . "' class='page-link' title='跳转到最后一页'>...$max_page</a>";
            echo "</li>";
        }

        //下一页
        echo "<li class='page-item'>";
        next_posts_link('▶');
        echo "</li>\n";

    }
}

//给上/下一页添加class blog.guluqiu.cc
add_filter('next_posts_link_attributes', 'posts_link_attributes');
add_filter('previous_posts_link_attributes', 'posts_link_attributes');
function posts_link_attributes()
{
    return 'class="page-link"';
}

/**
 * 文章相关
 */
/* 访问计数 */
//https://www.beizigen.com/1615.html
function bzg_set_post_views()
{
    global $post;
    if (!isset($post->ID) || !is_singular()) return;
    $cookie_name = 'views_' . $post->ID;
    if (isset($_COOKIE[$cookie_name])) return;
    $post_views = (int)get_post_meta($post->ID, 'views', true);
    if (empty($post_views)) {
        $post_views = 1;
    } else {
        $post_views = $post_views + 1;
    }
    update_post_meta($post->ID, 'views', $post_views);
    setcookie($cookie_name, 'yes', (current_time('timestamp') + 86400));
}

add_action('get_header', 'bzg_set_post_views');

function bzg_post_views($post_ID = '')
{
    global $post;
    $post_id = $post_ID;
    if (!$post_id) $post_id = $post->ID;
    if (!$post_id) return;
    $post_views = (int)get_post_meta($post_id, 'views', true);
    if (empty($post_views)) $post_views = 0;
    return $post_views;
}

//文章活动时间倒计时
function countdown($atts, $content = null)
{
    extract(shortcode_atts(array("time" => ''), $atts));
    date_default_timezone_set('PRC');
    $endtime = strtotime($time);
    $nowtime = time();
    global $endtimes;
    $endtimes = str_replace(array("-", " ", ":"), ",", $time);
    if ($endtime > $nowtime) {
        return '<div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
                    <div id="countdown" class="flex-row justify-content-center text-center">
                    <span id="time">内容正在加载中...</span>
                                        <strong> 
                                        <span id="day"></span>
                                        <span id="hour"></span>
                                        <span id="min"></span>
                                        <span id="sec"></span>
                                        </strong>
                                        </div>
                </div>
                ';
    } else {
        return '<div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show" role="alert">
                    <div id="countdown" class="flex-row justify-content-center text-center">
                                        <span id="time"><strong>当前活动已经过期了哦</strong></span>
                     </div>
                </div>';
    }
}

function countdown_js()
{
    global $endtimes;
    echo '<script>window.setInterval(function(){ShowCountDown(' . $endtimes . ');}, interval);</script>' . "\n";
}

add_shortcode('countdown', 'countdown');
add_action('wp_footer', 'countdown_js');
wp_register_script('countdown_js', get_template_directory_uri() . '/js/countdownjs.js', array(), '1.0', false);
wp_enqueue_script('countdown_js');


// 文章关键词seo keywords优化
function wp_keywords()
{
    global $s, $post;
    $keywords = '';
    if (is_single()) {  //如果是文章页，关键词则是：标签+分类ID
        if (get_the_tags($post->ID)) {
            foreach (get_the_tags($post->ID) as $tag) {
                $keywords .= $tag->name . ', ';
            }
        }
        foreach (get_the_category($post->ID) as $category) {
            $keywords .= $category->cat_name . ', ';
        }
        $keywords = substr_replace($keywords, '', -2);
    } elseif (is_home()) {
        $keywords = rebirth_option('site_meta_keywords');  //主页关键词设置
    } elseif (is_tag()) {  //标签页关键词设置
        $keywords = single_tag_title('', false);
    } elseif (is_category()) {//分类页关键词设置
        $keywords = single_cat_title('', false);
    } elseif (is_search()) {//搜索页关键词设置
        $keywords = esc_html($s, 1);
    } else {//默认页关键词设置
        $keywords = trim(wp_title('', false));
    }
    if ($keywords) {  //输出关键词
        return $keywords;
    }

    return "";
}

