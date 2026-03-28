<?php
if ('comments.php' == basename($_SERVER['SCRIPT_FILENAME']))
die ('Please do not load this page directly. Thanks!');
if (!empty($post->post_password)) {
	if ($_COOKIE['wp-postpass_' . COOKIEHASH] != $post->post_password) {
		?>
		<p><?php _e("This post is password protected. Enter the password to view comments."); ?><p>
		<?php
		return;
	}
}
$oddcomment = 'alt';
?>


<h2 class="comment-title">コメント</h2>
<a name="comments" id="comments"></a>
<?php if ($comments) : ?>
<p><?php comments_number('No Responses', 'One Response', '% Responses' );?> to '<?php the_title(); ?>'</p> 
<ol class="commentlist">
<?php foreach ($comments as $comment) : ?>
<li class="<?php echo tj_comment_class() ?>">
	<?php if ($comment->comment_approved == '0') : ?>
	このコメントは承認待ちです。
	<?php endif; ?>
	<?php comment_text() ?>
	<div class="meta">
	  <?php comment_author_link() ?>　<time><?php comment_date('Y/m/j') ?> - <?php comment_time() ?></time> <? edit_comment_link(__('Edit', 'sandbox'), ' ', ''); ?>
	</div>
</li>
<?php endforeach; ?>
</ol>

<?php else : ?>

<?php if ('open' == $post-> comment_status) : ?> 
<!-- If comments are open, but there are no comments. -->

<?php else : ?>
<!-- If comments are closed. -->
<p class="nocomments">Comments are closed.</p>
<?php endif; ?>
<?php endif; ?>


<?php if ('open' == $post-> comment_status) : ?>
<a name="respond" id="respond"></a>
<?php if ( get_option('comment_registration') && !$user_ID ) : ?>
<p>コメントするには<a href="<?php echo get_option('siteurl'); ?>/wp-login.php?redirect_to=<?php the_permalink(); ?>">ログイン</a>が必要です。</p>
<?php else : ?>

<form action="<?php echo get_option('siteurl'); ?>/wp-comments-post.php" method="post" id="commentform">
<div class="postinput">
<?php if ( $user_ID ) : ?>
<p><a href="<?php echo get_option('siteurl'); ?>/wp-admin/profile.php"><?php echo $user_identity; ?></a>でコメントする。<a href="<?php echo get_option('siteurl'); ?>/wp-login.php?action=logout" title="<?php _e('Log out of this account') ?>">ログアウト</a></p>

<?php else : ?>
<p><label for="author">お名前 <?php if ($req) _e('(required)'); ?></label><br>
<input class="comment" type="text" name="author" id="author" value="<?php echo $comment_author; ?>" size="22" tabindex="1" /></p>
<?php endif; ?>
<p><textarea name="comment" id="comment" cols="100%" rows="10" tabindex="4"></textarea></p>
<p><input class="submit" name="submit" type="submit" id="submit" tabindex="5" value="送信" title="送信">
<input type="hidden" name="comment_post_ID" value="<?php echo $id; ?>">
</p>
<?php do_action('comment_form', $post->ID); ?>
</div>
</form>
<?php endif; ?>
<?php endif; ?>