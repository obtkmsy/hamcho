<?php
/**
 * A single event in a events loop. Used by eo-loop-single-event.php
 *
 ***************** NOTICE: *****************
 *  Do not make changes to this file. Any changes made to this file
 * will be overwritten if the plug-in is updated.
 *
 * To overwrite this template with your own, make a copy of it (with the same name)
 * in your theme directory.
 *
 * WordPress will automatically prioritise the template in your theme directory.
 ***************** NOTICE: *****************
 *
 * @package Event Organiser (plug-in)
 * @since 3.0.0
 */
$title = (post_custom('display_title') !== false) ? post_custom('display_title') : get_the_title();
$image_src = (post_custom('display_image') !== false) ? post_custom('display_image') : get_the_post_thumbnail_url();
$id = (post_custom('display_number') !== false) ? post_custom('display_number'): 'Event' .sprintf('%03d',get_post()->event_id);
?>
   <div class="hamachonews" itemscope itemtype="http://schema.org/Event">
		<a href="<?php the_permalink(); ?>" class="bwWrapper" itemprop="url">
			<img data-original="<?php echo $image_src; ?>" src="<?php echo $image_src; ?>" alt="<?php echo $title; ?>" class="lazy">
		</a>
     <div class="txtarea">
      <a href="<?php the_permalink(); ?>">
      <ul class="clearfix">
       <li><?php echo $id; ?></li>
       <li><?php echo eo_format_event_occurrence(false, false, 'Y/m/d', ''); ?></li>
      </ul>
      <h3><?php echo $title; ?></h3>
      <!-- <a href="<?php the_permalink(); ?>"><?php echo post_custom('display_text'); ?></a> -->
     </a>
    </div>
   </div>
