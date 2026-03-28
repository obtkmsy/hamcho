<?php
/* head内要素削除 */
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'start_post_rel_link');
remove_action('wp_head', 'index_rel_link');
remove_action('wp_head', 'rel_canonical');
remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);

/* 絵文字のjs、css読み込み停止 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* サイトのadminバー非表示 */
add_filter('show_admin_bar','__return_false');

/* サムネイル */
add_theme_support( 'post-thumbnails' );
set_post_thumbnail_size(430, 430);

/* カスタムフィールド追加 */
add_action('admin_menu', 'add_custom_fields');
add_action('save_post', 'save_custom_fields');
function add_custom_fields() {
  add_meta_box( 'my_sectionid', '表示用追加項目', 'my_custom_fields', 'post');
}
function my_custom_fields() {
  global $post;
  $display_image = get_post_meta($post->ID,'display_image',true);
  $display_number = get_post_meta($post->ID,'display_number',true);
  $display_title = get_post_meta($post->ID,'display_title',true);
	 $display_text = get_post_meta($post->ID,'display_text',true);
  echo '<p>表示するサムネイルの画像パス<br>';
  echo '<input type="text" name="display_image" value="'.esc_html($display_image).'" size="60" /></p>';
  echo '<p>表示するナンバー<br>';
  echo '<input type="text" name="display_number" value="'.esc_html($display_number).'" size="60" /></p>';
  echo '<p>表示するタイトル<br>';
  echo '<input type="text" name="display_title" value="'.esc_html($display_title).'" size="60" /></p>';
  echo '<p>表示するテキスト<br>';
  echo '<input type="text" name="display_text" value="'.esc_html($display_text).'" size="60" /></p>';
}
function save_custom_fields( $post_id ) {
  if(!empty($_POST['display_image']))
    update_post_meta($post_id, 'display_image', $_POST['display_image'] );
  else delete_post_meta($post_id, 'display_image');
  if(!empty($_POST['display_number']))
    update_post_meta($post_id, 'display_number', $_POST['display_number'] );
  else delete_post_meta($post_id, 'display_number');
  if(!empty($_POST['display_title']))
    update_post_meta($post_id, 'display_title', $_POST['display_title'] );
  else delete_post_meta($post_id, 'display_title');
  if(!empty($_POST['display_text']))
    update_post_meta($post_id, 'display_text', $_POST['display_text'] );
  else delete_post_meta($post_id, 'display_text');
}

/* YAPPのCSS削除 */
add_action('wp_print_styles','lm_dequeue_header_styles');
function lm_dequeue_header_styles(){ wp_dequeue_style('yarppWidgetCss'); }
add_action('get_footer','lm_dequeue_footer_styles');
function lm_dequeue_footer_styles(){ wp_dequeue_style('yarppRelatedCss'); }
add_action('wp_print_styles','lm_dequeue_header_styles1');
function lm_dequeue_header_styles1(){ wp_dequeue_style('yarpp-thumbnails-yarpp-thumbnail'); }
add_action('get_footer','lm_dequeue_footer_styles1');
function lm_dequeue_footer_styles1(){ wp_dequeue_style('yarpp-thumbnails-yarpp-thumbnail'); }



/* コメント */
function tj_comment_class( $classname='' ) {
	global $comment, $post;
	$c = array();
	if ($classname)
		$c[] = $classname;
	// Collects the comment type (comment, trackback),
	$c[] = $comment->comment_type;
	// If the comment author has an id (registered), then print the log in name
	if ( $comment->user_id > 0 ) {
		$user = get_userdata($comment->user_id);
		// For all registered users, 'byuser'; to specificy the registered user, 'commentauthor+[log in name]'
		$c[] = "byuser comment-author-" . sanitize_title_with_dashes(strtolower($user->user_login));
		// For comment authors who are the author of the post
		if ( $comment->user_id === $post->post_author )
			$c[] = 'bypostauthor';
	}
	// Separates classes with a single space, collates classes for comment LI
	return join(' ', apply_filters('comment_class', $c));
}

if( !function_exists('display_thumbnail_src')):
  function display_thumbnail_src($post) {
    $custom_fields = get_post_custom( $post->ID );
    if(has_post_thumbnail($post->ID)) {
      return get_the_post_thumbnail($post->ID, 'full');
    }
    return '<img data-original="'. $custom_fields[ 'display_image' ] .'" src="' . $custom_fields[ 'display_image' ] .'" alt="' .$custom_fields[ 'display_title' ]. '" class="lazy">';
  }
endif;
?>
