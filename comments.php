<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && 'comments.php' == basename($_SERVER['SCRIPT_FILENAME']))
    die('Please do not load this page directly. Thanks!');
if (_lot('baolog-close-comment'))
    return;
global $post;
if (post_password_required()) {
    echo '<div class="divider"></div><div class="form-control" style="height: 5rem;"><span>请输入密码后再查看评论内容~</span></div>';
    return;
}
if ($post->comment_status == 'closed') {
    echo '<div class="divider"></div><div class="form-control" style="height: 5rem;"><span>该文章暂时关闭了评论哦~</span></div>';
    return;
}
?>
<div data-vue="comment-section" data-post-id="<?php echo $post->ID; ?>" data-logged-in="<?php echo is_user_logged_in() ? '1' : '0'; ?>"></div>
