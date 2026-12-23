<?php
/**
 * WooCommerce integration for UA WP Framework.
 *
 * @package UA_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register WooCommerce-specific Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function uawpf_wc_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'uaf_woocommerce',
		array(
			'title'       => __( 'WooCommerce store', 'ua-wpframework' ),
			'description' => __( 'Store layout and shopping header options.', 'ua-wpframework' ),
			'priority'    => 160,
		)
	);

	$wp_customize->add_setting(
		'uaf_wc_columns',
		array(
			'default'           => 4,
			'sanitize_callback' => function ( $value ) {
				return max( 2, min( 5, absint( $value ) ) );
			},
		)
	);
	$wp_customize->add_control(
		'uaf_wc_columns',
		array(
			'label'       => __( 'Products per row', 'ua-wpframework' ),
			'section'     => 'uaf_woocommerce',
			'type'        => 'select',
			'choices'     => array(
				2 => '2',
				3 => '3',
				4 => '4',
				5 => '5',
			),
		)
	);

	$wp_customize->add_setting(
		'uaf_wc_header_cart',
		array(
			'default'           => true,
			'sanitize_callback' => 'uaf_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'uaf_wc_header_cart',
		array(
			'label'   => __( 'Show cart in header', 'ua-wpframework' ),
			'section' => 'uaf_woocommerce',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'uaf_wc_product_shadow',
		array(
			'default'           => true,
			'sanitize_callback' => 'uaf_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'uaf_wc_product_shadow',
		array(
			'label'   => __( 'Product card shadow', 'ua-wpframework' ),
			'section' => 'uaf_woocommerce',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'uawpf_wc_customize_register', 20 );

/**
 * Load store styles only when WooCommerce is active.
 */
function uawpf_wc_enqueue_assets() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	wp_enqueue_style(
		'uawpf-woocommerce',
		UAF_URI . '/assets/css/woocommerce.css',
		array( 'uaf-main' ),
		UAF_VERSION
	);

	$columns = max( 2, min( 5, absint( get_theme_mod( 'uaf_wc_columns', 4 ) ) ) );
	$inline  = ':root{--uaf-wc-columns:' . $columns . ';}';
	wp_add_inline_style( 'uawpf-woocommerce', $inline );
}
add_action( 'wp_enqueue_scripts', 'uawpf_wc_enqueue_assets', 20 );

/**
 * Apply the selected product grid column count.
 *
 * @param int $columns Current columns.
 * @return int
 */
function uawpf_wc_loop_columns( $columns ) {
	return max( 2, min( 5, absint( get_theme_mod( 'uaf_wc_columns', $columns ) ) ) );
}
add_filter( 'loop_shop_columns', 'uawpf_wc_loop_columns', 20 );

/**
 * Add store-specific body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function uawpf_wc_body_classes( $classes ) {
	if ( class_exists( 'WooCommerce' ) ) {
		$classes[] = 'uawpf-woocommerce';
		if ( is_shop() || is_product_taxonomy() ) {
			$classes[] = 'uawpf-shop-archive';
		}
		if ( is_product() ) {
			$classes[] = 'uawpf-single-product';
		}
		if ( ! get_theme_mod( 'uaf_wc_product_shadow', true ) ) {
			$classes[] = 'uawpf-no-product-shadow';
		}
	}
	return $classes;
}
add_filter( 'body_class', 'uawpf_wc_body_classes' );

/**
 * Render a compact cart link in the theme header.
 */
function uawpf_wc_header_cart() {
	if ( ! class_exists( 'WooCommerce' ) || ! get_theme_mod( 'uaf_wc_header_cart', true ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}

	$count = WC()->cart->get_cart_contents_count();
	?>
	<div class="uaf-header-cart">
		<a class="uaf-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Shopping cart', 'ua-wpframework' ); ?>">
			<span class="uaf-cart-icon" aria-hidden="true">🛒</span>
			<span class="uaf-cart-label"><?php esc_html_e( 'Cart', 'ua-wpframework' ); ?></span>
			<span class="uaf-cart-count"><?php echo esc_html( $count ); ?></span>
			<span class="uaf-cart-total"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
		</a>
		<div class="uaf-mini-cart-panel" aria-label="<?php esc_attr_e( 'Mini cart', 'ua-wpframework' ); ?>">
			<?php woocommerce_mini_cart(); ?>
		</div>
	</div>
	<?php
}
add_action( 'uaf_header_shop_actions', 'uawpf_wc_header_cart' );

/**
 * Keep the header cart current after AJAX add-to-cart actions.
 *
 * @param array $fragments Existing fragments.
 * @return array
 */
function uawpf_wc_cart_fragments( $fragments ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}

	$count = WC()->cart->get_cart_contents_count();
	ob_start();
	?>
	<span class="uaf-cart-count"><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['.uaf-cart-count'] = ob_get_clean();

	ob_start();
	?>
	<span class="uaf-cart-total"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
	<?php
	$fragments['.uaf-cart-total'] = ob_get_clean();

	ob_start();
	?>
	<div class="uaf-mini-cart-panel" aria-label="<?php esc_attr_e( 'Mini cart', 'ua-wpframework' ); ?>">
		<?php woocommerce_mini_cart(); ?>
	</div>
	<?php
	$fragments['.uaf-mini-cart-panel'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'uawpf_wc_cart_fragments' );

/**
 * Improve the default related-products grid without replacing WooCommerce templates.
 *
 * @param array $args Related product arguments.
 * @return array
 */
function uawpf_wc_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = max( 2, min( 5, absint( get_theme_mod( 'uaf_wc_columns', 4 ) ) ) );
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'uawpf_wc_related_products_args' );

/**
 * Remove redundant wrappers from WooCommerce only when a theme wrapper is active.
 * Keep all native WooCommerce template hooks intact for extension compatibility.
 */
function uawpf_wc_wrapper_start() {
	echo '<div class="uaf-container uaf-content-grid uaf-store-layout">';
	if ( is_active_sidebar( 'uaf-left' ) ) {
		get_sidebar( 'left' );
	}
	echo '<main id="primary" class="site-main uaf-woocommerce-main">';
}
function uawpf_wc_wrapper_end() {
	echo '</main>';
	if ( is_active_sidebar( 'uaf-right' ) ) {
		get_sidebar( 'right' );
	}
	echo '</div>';
}
add_action( 'wp', function () {
	if ( class_exists( 'WooCommerce' ) && ! is_admin() && ! is_embed() ) {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		add_action( 'woocommerce_before_main_content', 'uawpf_wc_wrapper_start', 10 );
		add_action( 'woocommerce_after_main_content', 'uawpf_wc_wrapper_end', 10 );
	}
}, 20 );
