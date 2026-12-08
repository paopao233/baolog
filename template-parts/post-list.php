<ul class="list-group post-list mt-3">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <li class="list-group-item px-0">
            <div class="subject break-all">
                <h2><a class="mr-1" href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" target="_blank" rel="bookmark"><?php the_title(); ?></a></h2>
                <?php the_tags('', '', ''); ?>
            </div>
            <span class="num-font text-muted" style="flex-shrink: 0;"><?php the_time('Y-m-d H:i') ?></span>
        </li>
    <?php endwhile; endif; ?>
</ul>
