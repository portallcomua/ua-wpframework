<?php
/**
 * Search results.
 *
 * @package UA_Framework
 */

get_header();
?>
<?php do_action( 'uaf_before_main_content' ); ?>
<div class="uaf-container uaf-content-grid">
	<?php get_sidebar( 'left' ); ?>
	<main id="primary" class="site-main">
		<header class="page-header">
			<h1><?php printf( esc_html__( 'Search results for: %s', 'ua-wpframework' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="uaf-post-list">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'search' ); endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	<?php do_action( 'uaf_after_main_content' ); ?>
	</main>
	<?php get_sidebar( 'right' ); ?>
</div>
<?php get_footer(); ?>
