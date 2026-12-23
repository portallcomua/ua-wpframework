<?php
/**
 * Page content.
 *
 * @package UA_Framework
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header"><?php the_title( '<h1 class="entry-title">', '</h1>' ); ?></header>
	<?php if ( has_post_thumbnail() ) : ?><div class="entry-thumbnail"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
	<div class="entry-content"><?php the_content(); wp_link_pages(); ?></div>
</article>
