<?php
/**
 * Right sidebar.
 *
 * @package UA_Framework
 */

$layout = get_theme_mod( 'uaf_layout', 'right-sidebar' );
if ( ! in_array( $layout, array( 'right-sidebar', 'two-sidebars' ), true ) || ! is_active_sidebar( 'uaf-right' ) ) {
	return;
}
?>
<aside class="widget-area sidebar-right"><?php dynamic_sidebar( 'uaf-right' ); ?></aside>
