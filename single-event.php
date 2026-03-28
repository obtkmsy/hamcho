<?php
/**
 * The template for displaying a single event
 *
 * Please note that since 1.7, this template is not used by default. You can edit the 'event details'
 * by using the event-meta-event-single.php template.
 *
 * Or you can edit the entire single event template by creating a single-event.php template
 * in your theme. You can use this template as a guide.
 *
 * For a list of available functions (outputting dates, venue details etc) see http://codex.wp-event-organiser.com/
 *
 ***************** NOTICE: *****************
 *  Do not make changes to this file. Any changes made to this file
 * will be overwritten if the plug-in is updated.
 *
 * To overwrite this template with your own, make a copy of it (with the same name)
 * in your theme directory. See http://docs.wp-event-organiser.com/theme-integration for more information
 *
 * WordPress will automatically prioritise the template in your theme directory.
 ***************** NOTICE: *****************
 *
 * @package Event Organiser (plug-in)
 * @since 1.0.0
 */

//Call the template header
get_header(); ?>

	<?php while ( have_posts() ) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class("event-post"); ?>>
			<div class="event-post-content">
				<header class="event-header">
					<h1 class="event-title"><?php the_title(); ?></h1>
				</header>
				<div class="event-meta">
				<div class="event-meta-content">
					<h3 class="event-meta-title">Date</h3>
						<ul class="event-meta-dates">
						<?php if ( eo_recurs() ) {
							//Event recurs - display dates.
							$upcoming = new WP_Query(array(
								'post_type'         => 'event',
								'posts_per_page'    => -1,
								'event_series'      => get_the_ID(),
								'group_events_by'   => 'occurrence',
							));

							if ( $upcoming->have_posts() ) : ?>

										<?php
										while ( $upcoming->have_posts() ) {
											$upcoming->the_post();
											echo '<li>' . eo_format_event_occurrence() . '</li>';
										};
										?>

								<?php
								wp_reset_postdata();
								//With the ID 'eo-upcoming-dates', JS will hide all but the next 5 dates, with options to show more.
								wp_enqueue_script( 'eo_front' );
								?>
								<?php endif; ?>
						<?php } ?>
							<li><?= eo_format_event_occurrence(); ?></li>
						</ul>
					</div>
					<?php if ( eo_get_venue() ) { ?>
						<div class="event-meta-content">
							<h3 class="event-meta-title">Place</h3>
							<p class="event-meta-placeName"><?php eo_venue_name(); ?></p>
						</div>
					<?php } ?>
				</div>

				<div class="event-content">
					<div class="event-content-thumbanil">
						<?php echo get_the_post_thumbnail(get_the_ID(), 'full'); ?>
					</div>
					<?php the_content(); ?>
				</div><!-- .event-content -->
				<div class="event-summary">
					<div class="event-summary-content">
						<?php if ( eo_get_venue() ) {
							$address = eo_get_venue_address(); ?>
							<div class="event-meta-content">
								<h3 class="event-meta-title">Location</h3>
								〒<?= $address['postcode'] ?> <?= $address["state"] ?><?= $address["city"] ?><?= $address["address"] ?>
							</div>
						<?php } ?>

						<?php if ( get_the_terms( get_the_ID(), 'event-category' ) && ! is_wp_error( get_the_terms( get_the_ID(), 'event-category' ) ) ) { ?>
							<div class="event-meta-content">
								<h3 class="event-meta-title">Category</h3>
								<?php echo get_the_term_list( get_the_ID(),'event-category', '', ', ', '' ); ?>
							</div>
						<?php } ?>
					</div>
						<!-- Does the event have a venue? -->
					<?php if ( 'none' !== eventorganiser_get_option('map_provider') && eo_get_venue() && eo_venue_has_latlng(eo_get_venue()) ) : ?>
						<!-- Display map -->
						<div class="event-map">
							<?php echo eo_get_venue_map( eo_get_venue(), array( 'width' => '100%' ) ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<?php get_sidebar(); ?>

		</article><!-- #post-<?php the_ID(); ?> -->

	<?php endwhile; // end of the loop. ?>
	<?php
	$args = array(
		"post_type" => "event",
		'posts_per_page' => 4,
		'exclude' => get_the_ID(),
		'group_events_by' => 'series',
	);
	$posts = eo_get_events($args);
	if(count($posts) > 0):
		$custom_fields = get_post_custom( $post->ID );
	?>
	<div class="event-related">
		<h2 class="event-related-title">Other Events</h2>
		<div class="post-list clearfix">
			<?php foreach($posts as $post): // loop start?>
			<div class="hamachonews">
			<a href="<?= get_the_permalink($post->ID); ?>" class="bwWrapper"><?= display_thumbnail_src($post) ?></a>
				<div class="txtarea">
					<a href="<?= get_the_permalink($post->ID); ?>">
					<ul class="clearfix">
					<li><?= !empty($custom_fields['display_number']) ? $custom_fields['display_number'] : 'Event' .sprintf('%03d',$post->event_id); ?></li>
					<li><?= get_the_date("Y/m/d", $post->ID); ?></li>
					</ul>
					<h3><?= !empty($custom_fields['display_title']) ? $custom_fields['display_title'] : get_the_title($post->ID); ?></h3>
				</a>
				</div>
			</div>
			<?php endforeach; // loop end?>
		</div>
	</div>
	<?php endif; ?>

<!-- Call template footer -->
<?php get_footer();
