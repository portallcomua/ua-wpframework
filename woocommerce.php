<?php
/**
 * WooCommerce wrapper.
 *
 * @package UA_Framework
 */

get_header();
?>
<div class="uaf-container uaf-content-grid">
	<?php get_sidebar( 'left' ); ?>
	<main id="primary" class="site-main uaf-woocommerce-main">
		<?php woocommerce_content(); ?>
	</main>
	<?php get_sidebar( 'right' ); ?>
</div>
<?php get_footer(); ?>
