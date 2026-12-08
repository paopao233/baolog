<?php
$options = get_option('baolog_framework');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="content-language" content="zh-CN">
    <meta name="robots" Content="index,follow"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="renderer" content="webkit"/>
    <meta http-equiv="Cache-Control" content="no-transform">
    <meta http-equiv="Cache-Control" content="no-siteapp">
    <meta http-equiv='content-language' content='<?php echo get_locale() ?>'>
    <title><?php if (is_home()) {
            bloginfo('name');
            echo " - ";
            bloginfo('description');
        } else if (is_category()) {
            single_cat_title();
            echo " - ";
            bloginfo('name');
        } else if (is_single()) {
            single_post_title();
            echo " - ";
            bloginfo('name');
        } else if (is_search()) {
            echo '"' . get_search_query() . '"的搜索结果';
            echo " - ";
            bloginfo('name');
        } else if (is_404()) {
            echo "页面未找到";
        } else if (is_tag()) {
            single_tag_title();
            echo " - ";
            bloginfo('name');
        } else {
            wp_title('', true);
            echo " - ";
            bloginfo('name');
        } ?></title>
    <?php baolog_head_meta($options); ?>
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>"/>
    <link rel="icon" sizes="32x32" href="<?php
    echo $options['baolog-favicon'];
    ?>">
    <link rel="Bookmark" href="<?php
    echo $options['baolog-favicon'];
    ?>">

    <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" type="text/css" media="screen"/>
    <link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/assets/css/bootstrap.css">
    <link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/assets/css/baolog.css">
    <link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/assets/css/huux-notice.css" name="huux_notice">
    <?php wp_head(); ?>
</head>

<!--刷新缓存-->
<?php flush(); ?>
<div class="header mb-3">
    <div class="container">
        <div class="jumbotron d-lg-block d-none bg-white mb-0 text-center ">
            <h1><a href="<?php echo get_option('home'); ?>"><?php bloginfo('name') ?></a></h1>
            <span class="text-grey"><?php
                $options = get_option('baolog_framework');
                echo $options['baolog-description'];
                ?></span>
        </div>
        <?php
        echo '<div class="d-sm-none d-block text-center mt-4 navbar-logo-brand"><h2><a href="';
        echo get_option('home') . '">';
        echo bloginfo('name') . '</a></h2></div>';
        ?>

        <?php get_template_part('template-parts/nav'); ?>
