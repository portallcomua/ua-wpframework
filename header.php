<?php
/**
 * Header.
 *
 * @package UA_Framework
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'ua-wpframework' ); ?></a>

<div id="page" class="site">
	<?php if ( get_theme_mod( 'uaf_show_topbar', true ) && ( is_active_sidebar( 'uaf-topbar-left' ) || is_active_sidebar( 'uaf-topbar-right' ) ) ) : ?>
		<div class="uaf-topbar">
			<div class="uaf-container uaf-topbar-grid">
				<div><?php dynamic_sidebar( 'uaf-topbar-left' ); ?></div>
				<div><?php dynamic_sidebar( 'uaf-topbar-right' ); ?></div>
			</div>
		</div>
	<?php endif; ?>

	<?php do_action( 'uawpf_before_header' ); ?>
	<?php if ( function_exists( 'uawpf_vb_has_zone' ) && uawpf_vb_has_zone( 'header' ) ) : ?>
		<header id="masthead" class="site-header uawpf-custom-header"><?php uawpf_vb_render_zone( 'header' ); ?></header>
	<?php else : ?>
	<?php $header_style = get_theme_mod( 'uaf_header_style', 'logo-left' ); ?>
	<header id="masthead" class="site-header uaf-header-<?php echo esc_attr( $header_style ); ?>">
		<div class="uaf-container header-inner">
			<div class="site-branding"><?php uaf_site_branding(); ?></div>

			<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
				<span></span><span></span><span></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'ua-wpframework' ); ?></span>
			</button>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Main menu', 'ua-wpframework' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
			<div class="uawpf-menu-overlay" aria-hidden="true"></div>

			<div class="header-actions">
				<?php $phone = get_theme_mod( 'uaf_header_phone', '' ); ?>
				<?php if ( $phone ) : ?>
					<a class="header-phone" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
				<?php endif; ?>

				<?php
				$button_text = get_theme_mod( 'uaf_header_button_text', '' );
				$button_url  = get_theme_mod( 'uaf_header_button_url', '' );
				if ( $button_text && $button_url ) :
					?>
					<a class="uaf-button" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_text ); ?></a>
				<?php endif; ?>
				<?php do_action( 'uaf_header_shop_actions' ); ?>
			</div>
		</div>
	</header>
	<?php endif; ?>

	<?php do_action( 'uawpf_after_header' ); ?>
	<?php if ( is_front_page() && is_active_sidebar( 'uaf-header-banner' ) ) : ?>
		<section class="uaf-header-banner" aria-label="<?php esc_attr_e( 'Homepage banner', 'ua-wpframework' ); ?>"><div class="uaf-container"><?php dynamic_sidebar( 'uaf-header-banner' ); ?></div></section>
	<?php endif; ?>
	<?php if ( is_active_sidebar( 'uaf-breadcrumb' ) ) : ?>
		<div class="uaf-position-breadcrumb">
			<div class="uaf-container"><?php dynamic_sidebar( 'uaf-breadcrumb' ); ?></div>
		</div>
	<?php endif; ?>
