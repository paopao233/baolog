<?php get_header(); ?>
<main id="body">
    <div class="container">
        <div class="divider"></div>
        <div class="post-body">
            <div class="text-center bg-light py-2">
                "<span class="text-danger"> <?php single_cat_title(); ?> </span>" 的相关文章
            </div>
            <?php get_template_part('template-parts/post-list'); ?>
            <?php get_template_part('template-parts/pagination'); ?>
        </div>
    </div>
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
