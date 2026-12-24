<?php
/**
 * Magazine article card.
 *
 * @package UA_Framework
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'uaf-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="uaf-card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a>
	<?php endif; ?>
	<div class="uaf-card-body">
		<div class="uaf-card-category"><?php echo wp_kses_post( get_the_category_list( ' / ' ) ); ?></div>
		<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
		<div class="entry-meta"><?php uaf_posted_on(); ?></div>
		<div class="entry-summary"><?php echo wp_kses_post( wpautop( wp_trim_words( get_the_excerpt(), 26 ) ) ); ?></div>
		<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'ua-wpframework' ); ?> <span aria-hidden="true">→</span></a>
	</div>
</article>
