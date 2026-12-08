<?php
if (!defined('ABSPATH')) {
    exit;
}

//添加菜单
add_action('after_setup_theme', 'baolog_setup');
function baolog_setup()
{
    // register_nav_menus(); 是注册所有的 不能有选择
    register_nav_menus(array(
        'menu_primary' => '主导航',

    ));
}

//导航相关
//更改li样式
function baolog_menu_classes($classes, $item, $args)
{
    if ($args->theme_location == 'menu_primary') { //这里的 main 是菜单id
        $classes[] = 'nav-item'; //这里的 nav-item 是要添加的class类
    }
    return $classes;
}

//更改li a样式
function baolog_menu_link_class($atts, $item, $args)
{
    //有二级的一级a标签的class名是 nav-link dropdown-toggle
    if ($args->theme_location == 'menu_primary') {//这里的 main 是菜单id

        //如果是子菜单的话
        if (!$item->has_children && $item->menu_item_parent > 0) {
            // 子菜单的a标签样式
            $atts['class'] = 'dropdown-item';
        } else {
            $atts['class'] = 'nav-link';
        }
    }

    return $atts;
}

add_filter('nav_menu_link_attributes', 'baolog_menu_link_class', 1, 3);
add_filter('nav_menu_css_class', 'baolog_menu_classes', 1, 3);

//walker 导航的二级才需要
class baolog_Walker_Nav_Menu extends Walker_Nav_Menu
{
    //walker开始前添加
    function start_lvl(&$output, $depth = 0, $args = array())
    {
        //更改ul样式
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
        //更改主菜单a的样式
    }


    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
    {
        //解决下拉！
        $item_html = '';
        parent::start_el($item_html, $item, $depth, $args);

        if ($item->is_dropdown && $depth === 0) {
            $item_html = str_replace('<a', '<a class="nav-link dropdown-toggle" data-toggle="dropdown"', $item_html);
        }

        $output .= $item_html;
    }

    function display_element($element, &$children_elements, $max_depth, $depth = 0, $args, &$output)
    {
        if ($element->current)
            $element->classes[] = 'active nav_active';

        $element->is_dropdown = !empty($children_elements[$element->ID]);

        if ($element->is_dropdown) {
            if ($depth === 0) {
                $element->classes[] = 'dropdown';
            } elseif ($depth === 1) {
                // Extra level of dropdown menu,
                // as seen in http://twitter.github.com/bootstrap/components.html#dropdowns
                $element->classes[] = 'dropdown-submenu';
            }
        }

        parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
    }
}

//自动给有二级的导航的li元素增加dropdown blog.guluqiu.cc
function menu_set_dropdown($sorted_menu_items, $args)
{
    $last_top = 0;
    foreach ($sorted_menu_items as $key => $obj) {
        // it is a top lv item?
        if (0 == $obj->menu_item_parent) {
            // set the key of the parent
            $last_top = $key;
        } else {
            $sorted_menu_items[$last_top]->classes['dropdown'] = 'dropdown';
        }
    }
    return $sorted_menu_items;
}

add_filter('wp_nav_menu_objects', 'menu_set_dropdown', 10, 2);

//导航相关结束

// 移除wp-block-library-css
add_action('wp_enqueue_scripts', 'remove_block_library_css', 100);
function remove_block_library_css()
{
    wp_dequeue_style('wp-block-library');
}

// 去掉Wordpress挂件
function disable_dashboard_widgets()
{
    remove_meta_box('dashboard_primary', 'dashboard', 'core');//wordpress博客
    remove_meta_box('dashboard_secondary', 'dashboard', 'core');//wordpress其它新闻
    remove_meta_box('dashboard_right_now', 'dashboard', 'core');//wordpress概况
}

// 去除后台显示底部文字
function my_admin_footer_text()
{
    return '';
}

//开启友情链接
add_filter('pre_option_link_manager_enabled', '__return_true');

//删除wp_head一些配置
//https://blog.csdn.net/xinyflove/article/details/76760922
function remove_admin_login_header()
{
    remove_action('wp_head', '_admin_bar_bump_cb');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'index_rel_link');
    remove_action('wp_head', 'parent_post_rel_link', 10, 0);
    remove_action('wp_head', 'start_post_rel_link', 10, 0);
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'rest_output_link_wp_head', 10);

}

add_action('get_header', 'remove_admin_login_header');

//移除wp_head的dns预处理
function remove_dns_prefetch($hints, $relation_type)
{
    if ('dns-prefetch' === $relation_type) {
        return array_diff(wp_dependencies_unique_hosts(), $hints);
    }
    return $hints;
}

add_filter('wp_resource_hints', 'remove_dns_prefetch', 10, 2);


//the_tags过滤器
