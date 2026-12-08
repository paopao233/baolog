<?php
/* Template Name: 用户中心 */
get_header(); ?>
<main id="body"><div class="container"><div class="divider"></div>
<?php if (is_user_logged_in()) : $u = wp_get_current_user(); ?>
    <div data-vue="user-center" data-name="<?php echo esc_attr($u->display_name); ?>"
         data-avatar="<?php echo esc_url(get_avatar_url($u->ID, ['size' => 128])); ?>"
         data-joined="<?php echo esc_attr(date_i18n('Y-m-d', strtotime($u->user_registered))); ?>"></div>
<?php else : ?>
    <div class="post-body"><p>请先<a href="<?php echo esc_url(home_url('/login/')); ?>">登录</a>后查看用户中心。</p></div>
<?php endif; ?>
</div></main>
<?php get_sidebar(); get_footer(); ?>
