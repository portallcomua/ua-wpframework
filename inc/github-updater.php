<?php
/**
 * GitHub Releases updater for UA WP Framework.
 *
 * @package UA_WP_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Retrieve the latest public GitHub release. */
function uawpf_github_release() {
	$cache_key = 'uawpf_github_release';
	$release = get_site_transient( $cache_key );
	if ( false !== $release ) {
		return is_array( $release ) ? $release : array();
	}
	$response = wp_remote_get( 'https://api.github.com/repos/portallcomua/ua-wpframework/releases/latest', array(
		'timeout' => 15,
		'headers' => array(
			'Accept' => 'application/vnd.github+json',
			'User-Agent' => 'UA-WP-Framework/' . UAF_VERSION,
		),
	) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		set_site_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return array();
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) || empty( $data['tag_name'] ) || empty( $data['assets'] ) ) {
		set_site_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return array();
	}
	$package = '';
	foreach ( $data['assets'] as $asset ) {
		if ( isset( $asset['name'], $asset['browser_download_url'] ) && 'ua-wpframework.zip' === $asset['name'] ) {
			$package = esc_url_raw( $asset['browser_download_url'] );
			break;
		}
	}
	if ( ! $package ) {
		set_site_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return array();
	}
	$release = array(
		'version' => ltrim( sanitize_text_field( $data['tag_name'] ), 'vV' ),
		'package' => $package,
		'url' => ! empty( $data['html_url'] ) ? esc_url_raw( $data['html_url'] ) : '',
		'notes' => ! empty( $data['body'] ) ? wp_kses_post( $data['body'] ) : '',
	);
	set_site_transient( $cache_key, $release, 6 * HOUR_IN_SECONDS );
	return $release;
}

/** Inject the GitHub release into the WordPress theme update transient. */
function uawpf_update_theme_transient( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
		return $transient;
	}
	$release = uawpf_github_release();
	if ( empty( $release['version'] ) || version_compare( $release['version'], UAF_VERSION, '<=' ) ) {
		return $transient;
	}
	$stylesheet = get_template();
	$transient->response[ $stylesheet ] = array(
		'theme' => $stylesheet,
		'new_version' => $release['version'],
		'url' => $release['url'],
		'package' => $release['package'],
	);
	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'uawpf_update_theme_transient' );

/** Enable WordPress background updates for this theme. */
function uawpf_enable_theme_auto_updates( $update, $item ) {
	if ( is_object( $item ) && ! empty( $item->theme ) && get_template() === $item->theme ) {
		return true;
	}
	return $update;
}
add_filter( 'auto_update_theme', 'uawpf_enable_theme_auto_updates', 10, 2 );

/** Supply the theme information modal content. */
function uawpf_theme_update_details( $result, $action, $args ) {
	if ( 'theme_information' !== $action || empty( $args->slug ) || get_template() !== $args->slug ) {
		return $result;
	}
	$release = uawpf_github_release();
	if ( empty( $release['version'] ) ) {
		return $result;
	}
	return (object) array(
		'name' => 'UA WP Framework',
		'slug' => get_template(),
		'version' => $release['version'],
		'author' => '<a href="https://github.com/portallcomua">portallcomua</a>',
		'homepage' => $release['url'],
		'download_link' => $release['package'],
		'sections' => array(
			'description' => esc_html__( 'Lightweight universal framework for WordPress.', 'ua-wpframework' ),
			'changelog' => $release['notes'],
		),
	);
}
add_filter( 'themes_api', 'uawpf_theme_update_details', 10, 3 );

/** Clear release cache after a theme update. */
function uawpf_clear_update_cache( $upgrader, $options ) {
	if ( isset( $options['type'] ) && 'theme' === $options['type'] ) {
		delete_site_transient( 'uawpf_github_release' );
	}
}
add_action( 'upgrader_process_complete', 'uawpf_clear_update_cache', 10, 2 );
