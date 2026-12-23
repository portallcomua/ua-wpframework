<?php
/**
 * Default content.
 *
 * @package UA_Framework
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'uaf-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="uaf-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
	<?php endif; ?>
	<div class="uaf-card-body">
		<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
		<div class="entry-meta"><?php uaf_posted_on(); ?></div>
		<div class="entry-summary"><?php the_excerpt(); ?></div>
		<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'ua-wpframework' ); ?></a>
	</div>
</article>
