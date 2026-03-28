<?php
/*
YARPP Template: HAMACHO display
Author: mitcho (Michael Yoshitaka Erlewine)
Description: A simple example YARPP template.
*/
?>
<div class="related-link">
<h2><img src="<?php bloginfo('template_url'); ?>/image/single/relatedlink.svg" width="93" height="48" alt="Related Link"></h2>
<div class="post-list clearfix">
<?php if (have_posts()): while (have_posts()) : the_post(); ?>
 <div class="relatedlink">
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
	<?php endwhile; ?>
<?php else: ?>
<p>関連記事はありません。</p>
<?php endif; ?>
</div>
</div>

<style>

/* ========================================
 横幅968px 以上
=========================================== */

@media screen and (min-width: 968px){

.relatedlink {
 width: 285px;
 float: left;
 margin-right: 20px;
}
.relatedlink:nth-child(4) {
 margin-right: 0;
}

}

</style>
