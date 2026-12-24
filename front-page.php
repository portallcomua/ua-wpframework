<?php
/**
 * Magazine-style front page.
 *
 * @package UA_Framework
 */

get_header();
do_action( 'uaf_before_main_content' );
?>
<main id="primary" class="site-main uaf-front-page">
	<?php
	$hero_ids = array();
	$slider_enabled = (bool) get_theme_mod( 'uaf_home_slider_enabled', true );
	$slider_count   = max( 2, min( 6, absint( get_theme_mod( 'uaf_home_slider_count', 4 ) ) ) );

	if ( $slider_enabled ) :
		$hero_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $slider_count,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'meta_query'          => array(
					array(
						'key'     => '_thumbnail_id',
						'compare' => 'EXISTS',
					),
				),
			)
		);
		if ( $hero_query->have_posts() ) :
			?>
			<section class="uaf-home-hero" aria-label="<?php esc_attr_e( 'Featured articles', 'ua-wpframework' ); ?>" data-uaf-slider>
				<div class="uaf-hero-slides">
					<?php
					$slide_index = 0;
					while ( $hero_query->have_posts() ) :
						$hero_query->the_post();
						$hero_ids[] = get_the_ID();
						?>
						<article class="uaf-hero-slide<?php echo 0 === $slide_index ? ' is-active' : ''; ?>" aria-hidden="<?php echo 0 === $slide_index ? 'false' : 'true'; ?>">
							<a class="uaf-hero-image-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'full', array( 'class' => 'uaf-hero-image' ) ); ?></a>
							<div class="uaf-hero-content">
								<div class="uaf-hero-category"><?php echo wp_kses_post( get_the_category_list( ' / ' ) ); ?></div>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<a class="uaf-hero-read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'ua-wpframework' ); ?> <span aria-hidden="true">→</span></a>
							</div>
						</article>
						<?php
						$slide_index++;
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php if ( count( $hero_ids ) > 1 ) : ?>
					<div class="uaf-hero-controls">
						<button class="uaf-hero-prev" type="button" aria-label="<?php esc_attr_e( 'Previous slide', 'ua-wpframework' ); ?>">‹</button>
						<div class="uaf-hero-dots" role="group" aria-label="<?php esc_attr_e( 'Choose slide', 'ua-wpframework' ); ?>">
							<?php foreach ( $hero_ids as $dot_index => $hero_id ) : ?>
								<button type="button" class="uaf-hero-dot<?php echo 0 === $dot_index ? ' is-active' : ''; ?>" data-slide-to="<?php echo esc_attr( $dot_index ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show slide %d', 'ua-wpframework' ), $dot_index + 1 ) ); ?>" aria-current="<?php echo 0 === $dot_index ? 'true' : 'false'; ?>"></button>
							<?php endforeach; ?>
						</div>
						<button class="uaf-hero-next" type="button" aria-label="<?php esc_attr_e( 'Next slide', 'ua-wpframework' ); ?>">›</button>
					</div>
				<?php endif; ?>
			</section>
			<?php
		endif;
		wp_reset_postdata();
	endif;

	if ( ! is_home() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<section class="uaf-front-page-content entry-content"><?php the_content(); ?></section>
			<?php
		endwhile;
	endif;

	$paged = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
	$feed_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 6,
			'paged'               => $paged,
			'post__not_in'        => $hero_ids,
			'ignore_sticky_posts' => true,
		)
	);
	?>
	<section class="uaf-home-feed uaf-container">
		<header class="uaf-section-heading">
			<h1><?php esc_html_e( 'Latest articles', 'ua-wpframework' ); ?></h1>
		</header>
		<?php if ( $feed_query->have_posts() ) : ?>
			<div class="uaf-post-list">
				<?php
				while ( $feed_query->have_posts() ) :
					$feed_query->the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;
				?>
			</div>
			<?php
			$pagination = paginate_links(
				array(
					'total'     => $feed_query->max_num_pages,
					'current'   => $paged,
					'mid_size'  => 1,
					'prev_text' => __( 'Previous', 'ua-wpframework' ),
					'next_text' => __( 'Next', 'ua-wpframework' ),
				)
			);
			if ( $pagination ) :
				?>
				<nav class="navigation pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'ua-wpframework' ); ?>"><div class="nav-links"><?php echo wp_kses_post( $pagination ); ?></div></nav>
			<?php endif; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No articles have been published yet.', 'ua-wpframework' ); ?></p>
		<?php endif; ?>
	</section>
	<?php wp_reset_postdata(); ?>
	<?php do_action( 'uaf_after_main_content' ); ?>
</main>
<?php get_footer(); ?>
