<?php
/**
 * Single post.
 *
 * @package UA_Framework
 */

get_header();
?>
<?php do_action( 'uaf_before_main_content' ); ?>
<div class="uaf-container uaf-content-grid">
	<?php get_sidebar( 'left' ); ?>
	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'single' );
			the_post_navigation();
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	<?php do_action( 'uaf_after_main_content' ); ?>
	</main>
	<?php get_sidebar( 'right' ); ?>
</div>
<?php
get_footer();
