<?php
if (!defined('ABSPATH')) {
    exit;
}

//评论开启@人 回复
function baolog_comment_add_at($comment_text, $comment = '')
{
    if ($comment->comment_parent > 0 & $comment->user_id == 1) {
        $comment_text = '<span class="badge badge-dark atwho">@ ' . get_comment_author($comment->comment_parent) . '</span> ' . $comment_text . '';
    }
    if ($comment->comment_parent > 0 & $comment->user_id != 1) {
        $comment_text = '<span class="badge badge-dark atwho">@ ' . get_comment_author($comment->comment_parent) . '</span> ' . $comment_text;
    }
    return $comment_text;
}

add_filter('comment_text', 'baolog_comment_add_at', 20, 2);

//返回本文章多少条评论
function baolog_comments_counts($postid = 0, $which = 0)
{
    $comments = get_comments('status=approve&type=comment&post_id=' . $postid); //获取文章的所有评论
    if ($comments) {
        $i = 0;
        $j = 0;
        $commentusers = array();
        foreach ($comments as $comment) {
            ++$i;
            if ($i == 1) {
                $commentusers[] = $comment->comment_author_email;
                ++$j;
            }
            if (!in_array($comment->comment_author_email, $commentusers)) {
                $commentusers[] = $comment->comment_author_email;
                ++$j;
            }
        }
        $output = array($j, $i);
        $which = ($which == 0) ? 0 : 1;
        return $output[$which]; //返回评论人数
    }
    return 0; //没有评论返回 0
}

// 移除默认评论框下的三个输入框
add_filter('comment_form_default_fields', 'remove_website_field');
function remove_website_field($fields)
{

    if (isset($fields['url'])||isset($fields['author'])||isset($fields['email']) ) {
        unset($fields['email']);
        // unset($fields['cookies']);|| isset($fields['cookies'])
        unset($fields['url']);
        unset($fields['author']);
    }
    return $fields;
}

// 更改“在此浏览器中保存我的显示名称、邮箱地址和网站地址，以便下次评论时使用。”提示
add_filter( 'comment_form_default_fields', 'tu_filter_comment_fields', 20 );
function tu_filter_comment_fields( $fields ) {
    $commenter = wp_get_current_commenter();

    $consent   = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';

    $fields['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $consent . ' />' . '<label for="wp-comment-cookies-consent" style="color: gray;">在此网站保存评论信息，已方便下次评论。</label></p>';

    return $fields;
}

// Remove the logout link in comment form
add_filter('comment_form_logged_in', '__return_empty_string');

//TODO 禁止解析html的评论内容

//取消评论转义
remove_filter('comment_text', 'wptexturize');

//屏蔽纯英文评论和纯日文
function refused_english_comments($incoming_comment)
{
    $pattern = '/[一-龥]/u';
    // 禁止全英文评论
    if (!preg_match($pattern, $incoming_comment['comment_content'])) {
        wp_die("您的评论中必须包含汉字!");
    }
    $pattern = '/[あ-んア-ン]/u';
    // 禁止日文评论
    if (preg_match($pattern, $incoming_comment['comment_content'])) {
        wp_die("评论禁止包含日文!");
    }
    return ($incoming_comment);
}

add_filter('preprocess_comment', 'refused_english_comments');

//自定义评论内容的样式
//http://wanlimm.com/77201505264102.html
function aurelius_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment; ?>

    <div class="card mt-3" id="gb_89" id="li-comment<?php comment_ID(); ?>">
        <div class="card-body">
            <div class="card-user-info comment_card_user_info">
                <div class="d-flex align-items-center">
                    <?php if (function_exists('get_avatar') && get_option('show_avatars')) {
                        echo get_avatar($comment, 48, '', '', array('class' => 'avatar-1 mr-2'));
                    } ?>
                    <span><?php printf(__('%s'), get_comment_author_link()); ?></span>
                </div>
                <span><?php echo get_comment_time('Y-m-d H:i'); ?></span>
                <?php comment_reply_link(array_merge($args, array('reply_text' => '回复', 'depth' => $depth, 'max_depth' => $args['max_depth'])))
                ?>

            </div>
            <div class="card-text mt-3">
                <div class="gb-question">
                    <?php if ($comment->comment_approved == '0') : ?>
                        <em style="color: red">你的评论正在审核，稍后会显示出来！</em><br/>
                    <?php endif; ?>
                    <?php comment_text(); ?>

                </div>
            </div>

        </div>
    </div>
<?php }


//自定义提交评论按钮的样式
// define the comment_form_submit_button callback
//https://wordpress.stackexchange.com/questions/225477/how-to-wrap-submit-button-of-comment-form-with-div
function filter_comment_form_submit_button($submit_button, $args)
{
    // make filter magic happen here...
    $submit_before = '<div class="comment_card_submit" style="
    display: flex;
    justify-content: space-between;"> 
   <div class=""></div>';
    $submit_after = '</div>';
    return $submit_before . $submit_button . $submit_after;
}


add_filter('comment_form_submit_button', 'filter_comment_form_submit_button', 10, 2);

