<?php
/**
 * 404 template.
 *
 * @package UA_Framework
 */

get_header();
?>
<main id="primary" class="site-main uaf-container uaf-error-page">
	<h1><?php esc_html_e( 'Page not found', 'ua-wpframework' ); ?></h1>
	<p><?php esc_html_e( 'Check the address or use search.', 'ua-wpframework' ); ?></p>
	<?php get_search_form(); ?>
</main>
<?php get_footer(); ?>
