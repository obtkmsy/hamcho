<?php
/**
 * The template for displaying an event-category page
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

<article class="archive archive-event clearfix">

	<!-- Page header, display category title-->
		<h1 class="archive-event-title">
			<img width="215" src="<?php bloginfo('template_url'); ?>/image/title/ttl-event.svg" alt="EventSchedule">
		</h1>
		<p class="archiveleadtxt_areaguide">日本橋浜町界隈のイベント情報をまとめてご紹介</p>

		<!-- If the category has a description display it-->
		<?php
		$category_description = category_description();
		if ( ! empty( $category_description ) ) {
			echo apply_filters( 'category_archive_meta', '<p class="archiveleadtxt_areaguide">' . $category_description . '</p>' );
		}
		?>
		<div class="post-list archive">
			<?php eo_get_template_part( 'eo-loop-events' ); //Lists the events ?>
		</div>

		<?php get_sidebar(); ?>
		
</article>

<?php get_footer();
