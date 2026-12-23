<?php
/**
 * Static front page.
 *
 * @package UA_Framework
 */

get_header();
?>
<?php do_action( 'uaf_before_main_content' ); ?>
<main id="primary" class="site-main uaf-front-page">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
<?php do_action( 'uaf_after_main_content' ); ?>
	</main>
<?php
get_footer();
