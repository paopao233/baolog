<?php
/* Template Name: 用户中心 */
get_header(); ?>
<main id="body"><div class="container"><div class="divider"></div>
<div class="post-body">
<?php if (is_user_logged_in()) : ?>
    <h2 class="mb-3"><?php echo esc_html(wp_get_current_user()->display_name); ?> 的用户中心</h2>
    <div data-vue="user-center"></div>
<?php else : ?>
    <p>请先<a href="<?php echo esc_url(home_url('/login/')); ?>">登录</a>后查看用户中心。</p>
<?php endif; ?>
</div></div></main>
<?php get_sidebar(); get_footer(); ?>
