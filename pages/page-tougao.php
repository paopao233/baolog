<?php
/**
 * Template Name: tougao
 */
get_header();
$current_user = wp_get_current_user();
$cats = array_map(function ($c) { return ['id' => $c->term_id, 'name' => $c->name]; }, get_categories(['hide_empty' => false]));
?>
<main id="body">
    <div class="container">
        <div class="divider"></div>
        <div class="thread-body">
            <div class="thread-top text-center my-4">
                <h1 class="title font-weight-bold mb-3"><?php the_title(); ?></h1>
            </div>
            <div class="divider"></div>
            <div class="thread-content message break-all">
                <?php the_content(); ?>
                <div data-vue="tougao-form"
                     data-name="<?php echo esc_attr($current_user->ID ? $current_user->user_login : ''); ?>"
                     data-email="<?php echo esc_attr($current_user->ID ? $current_user->user_email : ''); ?>"
                     data-site="<?php echo esc_attr($current_user->ID ? $current_user->user_url : ''); ?>"
                     data-categories="<?php echo esc_attr(wp_json_encode($cats)); ?>"></div>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>
