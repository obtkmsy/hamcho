<?php get_header(); ?>
<article>
  <?php if (is_category()) { ?><h1><?php single_cat_title(); ?></h1><?php } ?>
  <div class="post-list archive">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <div>
      <a href="<?php the_permalink(); ?>"><img src="<?php echo post_custom('display_image'); ?>" alt="<?php echo post_custom('display_title'); ?>"></a>
      <h3><a href="<?php the_permalink(); ?>"><?php echo post_custom('display_title'); ?></a></h3>
      <a href="<?php the_permalink(); ?>"><?php echo post_custom('display_text'); ?></a>
    </div>
    <?php endwhile; else: ?>
    <div class="warning">
	     <p>まだ記事はありません。</p>
    </div>
    <?php endif; ?>
    <div id="page-navi">
      <?php if(function_exists('wp_pagenavi')) { wp_pagenavi(); } ?>
    </div>
  </div>
</article>
<?php get_footer(); ?>
