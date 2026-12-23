<?php
/**
 * Main template.
 *
 * @package UA_Framework
 */

get_header();
?>
<?php do_action( 'uaf_before_main_content' ); ?>
<div class="uaf-container uaf-content-grid">
	<?php get_sidebar( 'left' ); ?>
	<main id="primary" class="site-main">
		<?php if ( have_posts() ) : ?>
			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header class="page-header"><h1><?php single_post_title(); ?></h1></header>
			<?php endif; ?>

			<div class="uaf-post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	<?php do_action( 'uaf_after_main_content' ); ?>
	</main>
	<?php get_sidebar( 'right' ); ?>
</div>
<?php
get_footer();
