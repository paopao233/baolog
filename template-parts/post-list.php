<ul class="mt-3 divide-y divide-gray-100">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <li class="py-3 flex items-start justify-between gap-4">
            <div class="break-all">
                <h2 class="text-base font-normal"><a class="mr-1 text-gray-800 hover:text-blue-500" href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" target="_blank" rel="bookmark"><?php the_title(); ?></a></h2>
                <?php the_tags('', '', ''); ?>
            </div>
            <span class="text-gray-400 text-sm shrink-0"><?php the_time('Y-m-d H:i') ?></span>
        </li>
    <?php endwhile; endif; ?>
</ul>
