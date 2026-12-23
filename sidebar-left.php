<?php
/**
 * Left sidebar.
 *
 * @package UA_Framework
 */

$layout = get_theme_mod( 'uaf_layout', 'right-sidebar' );
if ( ! in_array( $layout, array( 'left-sidebar', 'two-sidebars' ), true ) || ! is_active_sidebar( 'uaf-left' ) ) {
	return;
}
?>
<aside class="widget-area sidebar-left"><?php dynamic_sidebar( 'uaf-left' ); ?></aside>
