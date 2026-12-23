<?php
/**
 * Template helpers.
 *
 * @package UA_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uaf_posted_on() {
	printf(
		'<span class="posted-on">%s</span>',
		esc_html( get_the_date() )
	);
}

function uaf_site_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		printf(
			'<a class="site-title" href="%1$s">%2$s</a>',
			esc_url( home_url( '/' ) ),
			esc_html( get_bloginfo( 'name' ) )
		);
		$description = get_bloginfo( 'description' );
		if ( $description ) {
			printf( '<div class="site-description">%s</div>', esc_html( $description ) );
		}
	}
}
