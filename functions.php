<?php
/**
 * UA WP Framework functions.
 *
 * @package UA_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'UAF_VERSION' ) ) {
	define( 'UAF_VERSION', '0.8.0-beta.3' );
}
if ( ! defined( 'UAF_DIR' ) ) {
	define( 'UAF_DIR', get_template_directory() );
}
if ( ! defined( 'UAF_URI' ) ) {
	define( 'UAF_URI', get_template_directory_uri() );
}

require_once UAF_DIR . '/inc/customizer.php';
require_once UAF_DIR . '/inc/template-tags.php';
require_once UAF_DIR . '/inc/framework.php';
require_once UAF_DIR . '/inc/visual-builder.php';
require_once UAF_DIR . '/inc/woocommerce.php';
require_once UAF_DIR . '/inc/color-system.php';
require_once UAF_DIR . '/inc/starter-templates.php';
require_once UAF_DIR . '/inc/github-updater.php';

function uaf_setup() {
	load_theme_textdomain( 'ua-wpframework', UAF_DIR . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 360, 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array(
		'primary' => __( 'Main menu', 'ua-wpframework' ),
		'footer'  => __( 'Footer menu', 'ua-wpframework' ),
	) );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 320,
		'single_image_width'    => 720,
		'product_grid'           => array( 'default_rows' => 3, 'min_rows' => 1, 'max_rows' => 8, 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 5 ),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'uaf_setup' );

function uaf_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'uaf_content_width', 1200 );
}
add_action( 'after_setup_theme', 'uaf_content_width', 0 );

function uaf_widgets_init() {
	$sidebars = array(
		'topbar-left' => __( 'Top bar — left', 'ua-wpframework' ),
		'topbar-right' => __( 'Top bar — right', 'ua-wpframework' ),
		'header-banner' => __( 'Homepage banner (below header)', 'ua-wpframework' ),
		'breadcrumb' => __( 'Position below header', 'ua-wpframework' ),
		'left' => __( 'Left sidebar', 'ua-wpframework' ),
		'right' => __( 'Right sidebar', 'ua-wpframework' ),
		'before-footer' => __( 'Before footer', 'ua-wpframework' ),
		'footer-1' => __( 'Footer 1', 'ua-wpframework' ),
		'footer-2' => __( 'Footer 2', 'ua-wpframework' ),
		'footer-3' => __( 'Footer 3', 'ua-wpframework' ),
		'footer-4' => __( 'Footer 4', 'ua-wpframework' ),
	);
	foreach ( $sidebars as $id => $name ) {
		register_sidebar( array(
			'name' => $name,
			'id' => 'uaf-' . $id,
			'before_widget' => '<section id="%1$s" class="widget uaf-widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h3 class="widget-title">',
			'after_title' => '</h3>',
		) );
	}
}
add_action( 'widgets_init', 'uaf_widgets_init' );

function uaf_assets() {
	wp_enqueue_style( 'uaf-main', UAF_URI . '/assets/css/main.css', array(), UAF_VERSION );
	wp_enqueue_style( 'uaf-style', get_stylesheet_uri(), array( 'uaf-main' ), UAF_VERSION );
	wp_enqueue_script( 'uaf-navigation', UAF_URI . '/assets/js/navigation.js', array(), UAF_VERSION, true );
	$primary = sanitize_hex_color( get_theme_mod( 'uaf_primary_color', '#0057b8' ) );
	$accent = sanitize_hex_color( get_theme_mod( 'uaf_accent_color', '#ffd700' ) );
	$width = absint( get_theme_mod( 'uaf_container_width', 1200 ) );
	$inline = ':root{--uaf-primary:' . ( $primary ?: '#0057b8' ) . ';--uaf-accent:' . ( $accent ?: '#ffd700' ) . ';--uaf-container:' . max( 960, min( 1600, $width ) ) . 'px;}';
	wp_add_inline_style( 'uaf-main', $inline );
}
add_action( 'wp_enqueue_scripts', 'uaf_assets' );

function uaf_body_classes( $classes ) {
	$classes[] = 'uaf-layout-' . sanitize_html_class( get_theme_mod( 'uaf_layout', 'right-sidebar' ) );
	$classes[] = get_theme_mod( 'uaf_boxed', false ) ? 'uaf-boxed' : 'uaf-wide';
	$options = function_exists( 'uawpf_get_options' ) ? uawpf_get_options() : array();
	if ( ! empty( $options['header_sticky'] ) ) {
		$classes[] = 'uaf-sticky-enabled';
	}
	return $classes;
}
add_filter( 'body_class', 'uaf_body_classes' );

function uaf_excerpt_length() {
	return absint( get_theme_mod( 'uaf_excerpt_length', 28 ) );
}
add_filter( 'excerpt_length', 'uaf_excerpt_length', 999 );

function uaf_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'uaf_excerpt_more' );
