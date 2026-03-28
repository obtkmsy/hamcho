<?php get_header(); ?>
<article class="toppage">
  <div class="calendar-container">
    <h1 class="calendar-title">
      <img src="<?= get_template_directory_uri(); ?>/image/title/eventschedule.png" alt="Event Schedule">
    </h1>
    <p class="calendar-description">日本橋浜町界隈のイベント情報を<br class="sp" />まとめてご紹介</p>
    <div class="calendar-content">
    <?php // カレンダー表示
      $fullCalendar = eo_get_event_fullcalendar(
          array (
              'headerright' => "prev,next",
              'titleformatmonth' => "Y年 F",
              'titleformatday' => "Y年 F j日",
              'columnformatmonth' => 'D',
              'tooltip' => false,
              'responsive' => false
          )
      );
      echo $fullCalendar;
    ?>
    </div>
  </div>
  <h3><img src="<?php bloginfo('template_url'); ?>/image/top/ttl-posts.svg" width="66" height="21" alt="Posts"></h3>

  <div class="post-list">
    <?php //初回投稿表示件数6件
    $posts = get_posts('numberposts=12'); //取得する投稿の数
    global $post;
    if($posts): foreach($posts as $post): setup_postdata($post);
    ?>
    <div class="hamachonews">
      <a href="<?php the_permalink(); ?>" class="bwWrapper"><img src="<?php echo post_custom('display_image'); ?>" alt="<?php echo post_custom('display_title'); ?>"></a>

      <div class="txtarea">
       <a href="<?php the_permalink(); ?>">
       <ul class="clearfix">
        <li><?php echo post_custom('display_number'); ?></li>
        <li><?php echo get_the_time('Y/m/d'); ?></li>
       </ul>
       <h3><?php echo post_custom('display_title'); ?></h3>
       <!-- <a href="<?php the_permalink(); ?>"><?php echo post_custom('display_text'); ?></a> -->
      </a>
     </div>
    </div>
    <?php endforeach; endif; ?>
  </div>
  <!-- /.post-list -->

  <?php if (wp_is_mobile()): else: //文字拡大機能 ?>
  <div class="font-size font-size-top">
   <img src="<?php bloginfo('template_url'); ?>/image/font-size/big.svg" width="36" height="15" alt="大">
   <img src="<?php bloginfo('template_url'); ?>/image/font-size/small.svg" width="34" height="13" alt="小">
  </div>
  <?php endif; ?>

  <a href="#" id="more_disp" class="aligncenter" style="text-align:center;"><img src="/wp-content/themes/hamacho/image/common/icon-more.svg" alt="MORE" /></a>
</article>


<!--========== JS ==========-->
<script type="text/javascript">
	var now_post_num = 12; // 現在表示されている数
	var get_post_num = 6; // 一度に取得する数

	$("a#more_disp").on("click", function() {
		$.ajax({
			type: 'post',
			url: '<?php bloginfo('template_url'); ?>/more-disp.php',
			data: {
				'now_post_num': now_post_num,
				'get_post_num': get_post_num
			},
			success: function(data) {
				now_post_num = now_post_num + get_post_num;
				console.log(data);
				data = JSON.parse(data);
				console.log(data);
				$(".post-list").append(data['html']);
				$('.bwWrapper').BlackAndWhite();
				if (data['noDataFlg']) {
					$("#more_disp").remove();
				}
			}
		});
		return false;
	});
</script>

<?php get_footer(); ?>
