<?php
if (!defined('ABSPATH')) { exit; }

function baolog_head_meta($options) {
?>
    <?php
    $keywords = $options['baolog-keywords'];
    $description = $options['baolog-description'];
    if (is_home()) {
        if ($description == null) {
            $description = get_bloginfo('description');
        }
    } else if (is_single()) {
        global $post;
        $post_excerpt = get_post_meta($post->ID, 'description', true);
        $keywords = get_post_meta($post->ID, 'keywords', true);
        if ($post_excerpt != "") {
            $description = $post_excerpt;
        } else {
            $description = str_replace("\n", "", mb_strimwidth(strip_tags($post->post_content), 0, 200, "…", 'utf-8'));
        }

        if ($keywords == '') {
            $tags = wp_get_post_tags($post->ID);
            foreach ($tags as $tag) {
                $keywords = $keywords . $tag->name . ", ";
            }
            $keywords = rtrim($keywords, ', ');
        }
    } else if (is_tag()) {
        // 标签的description可以到后台 - 文章 - 标签，修改标签的描述
        $description = tag_description();
        $keywords = single_tag_title('', false);
        if ($description == '') {
            $description = "这是" . $keywords . "的标签页面描述";
        }

    } else if (is_category()) {
        $description = category_description();
        $keywords = single_tag_title('', false);
        if ($description == '') {
            $description = "这是" . $keywords . "的目录页面描述";
        }
    } else if (is_page()) {
        global $post;
        $keywords = get_post_meta($post->ID, 'keywords', true);
        $description = get_post_meta($post->ID, 'description', true);
        $page_title = explode(" &#8211; ", wp_get_document_title());
        if ($description == '') {
            $description = "这是" . $page_title[0] . "的页面描述";
        }
        if ($keywords == '') {
            $keywords = $page_title[0];
        }
    }

    $description = trim(strip_tags($description));
    $keywords = trim(strip_tags($keywords));

    if (post_password_required() == false) { ?>
        <meta name="description" content="<?php echo $description; ?>"/>
        <meta name="keywords" content="<?php echo $keywords; ?>"/>
    <?php } else { ?>
        <meta name="keywords" content="加密页面"/>
        <meta name="description" content="这是一个加密页面，请输入密码后再查看~"/>
    <?php } ?>
<?php
}
