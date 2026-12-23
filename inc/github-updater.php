<?php
/**
 * GitHub Releases updater for UA WP Framework.
 *
 * Beta builds use GitHub prereleases. Stable installations continue to use
 * /releases/latest, so a test release cannot be installed by stable sites.
 *
 * @package UA_WP_Framework
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function uawpf_is_testing_channel() {
	return (bool) preg_match( '/-(beta|rc)(\.|-)/i', UAF_VERSION );
}

/** Retrieve the latest release from the channel matching this installed build. */
function uawpf_github_release( $force_refresh = false ) {
	$testing = uawpf_is_testing_channel();
	$cache_key = $testing ? 'uawpf_github_release_beta' : 'uawpf_github_release_stable';
	if ( $force_refresh ) {
		delete_site_transient( $cache_key );
	}
	$cached = get_site_transient( $cache_key );
	if ( false !== $cached ) { return is_array( $cached ) ? $cached : array(); }

	$endpoint = $testing
		? 'https://api.github.com/repos/portallcomua/ua-wpframework/releases?per_page=30'
		: 'https://api.github.com/repos/portallcomua/ua-wpframework/releases/latest';
	$response = wp_remote_get( $endpoint, array(
		'timeout' => 15,
		'headers' => array( 'Accept' => 'application/vnd.github+json', 'User-Agent' => 'UA-WP-Framework/' . UAF_VERSION ),
	) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		set_site_transient( $cache_key, array(), 2 * MINUTE_IN_SECONDS );
		return array();
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) ) { $data = array(); }
	if ( $testing ) {
		$selected = array();
		foreach ( $data as $candidate ) {
			if ( empty( $candidate['prerelease'] ) || empty( $candidate['tag_name'] ) || empty( $candidate['assets'] ) ) { continue; }
			$has_package = false;
			foreach ( $candidate['assets'] as $asset ) {
				if ( isset( $asset['name'], $asset['browser_download_url'] ) && 'ua-wpframework.zip' === $asset['name'] ) { $has_package = true; break; }
			}
			if ( $has_package ) { $selected = $candidate; break; }
		}
		$data = $selected;
	}
	if ( empty( $data['tag_name'] ) || empty( $data['assets'] ) ) {
		set_site_transient( $cache_key, array(), 2 * MINUTE_IN_SECONDS );
		return array();
	}
	$package = '';
	foreach ( $data['assets'] as $asset ) {
		if ( isset( $asset['name'], $asset['browser_download_url'] ) && 'ua-wpframework.zip' === $asset['name'] ) {
			$package = esc_url_raw( $asset['browser_download_url'] ); break;
		}
	}
	if ( ! $package ) { set_site_transient( $cache_key, array(), 2 * MINUTE_IN_SECONDS ); return array(); }
	$release = array(
		'version' => ltrim( sanitize_text_field( $data['tag_name'] ), 'vV' ),
		'package' => $package,
		'url' => ! empty( $data['html_url'] ) ? esc_url_raw( $data['html_url'] ) : '',
		'notes' => ! empty( $data['body'] ) ? wp_kses_post( $data['body'] ) : '',
		'channel' => $testing ? 'beta' : 'stable',
	);
	set_site_transient( $cache_key, $release, 5 * MINUTE_IN_SECONDS );
	return $release;
}

function uawpf_update_theme_transient( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked ) ) { return $transient; }
	$release = uawpf_github_release( true );
	if ( empty( $release['version'] ) || version_compare( $release['version'], UAF_VERSION, '<=' ) ) { return $transient; }
	$stylesheet = get_template();
	$transient->response[ $stylesheet ] = array(
		'theme' => $stylesheet, 'new_version' => $release['version'], 'url' => $release['url'], 'package' => $release['package'],
	);
	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'uawpf_update_theme_transient' );

/** Beta builds are updated manually during testing; stable channel keeps normal WP auto-updates. */
function uawpf_enable_theme_auto_updates( $update, $item ) {
	if ( is_object( $item ) && ! empty( $item->theme ) && get_template() === $item->theme ) {
		return uawpf_is_testing_channel() ? false : true;
	}
	return $update;
}
add_filter( 'auto_update_theme', 'uawpf_enable_theme_auto_updates', 10, 2 );

function uawpf_theme_update_details( $result, $action, $args ) {
	if ( 'theme_information' !== $action || empty( $args->slug ) || get_template() !== $args->slug ) { return $result; }
	$release = uawpf_github_release();
	if ( empty( $release['version'] ) ) { return $result; }
	return (object) array(
		'name' => 'UA WP Framework', 'slug' => get_template(), 'version' => $release['version'],
		'author' => '<a href="https://github.com/portallcomua">portallcomua</a>', 'homepage' => $release['url'],
		'download_link' => $release['package'],
		'sections' => array(
			'description' => esc_html__( 'Flexible WordPress theme framework.', 'ua-wpframework' ),
			'changelog' => $release['notes'],
		),
	);
}
add_filter( 'themes_api', 'uawpf_theme_update_details', 10, 3 );

/**
 * A manual WordPress theme-update check must also invalidate our GitHub cache.
 * Otherwise an earlier empty GitHub response can hide a newly published release.
 */
function uawpf_clear_github_cache_on_theme_check() {
	delete_site_transient( 'uawpf_github_release_beta' );
	delete_site_transient( 'uawpf_github_release_stable' );
}
add_action( 'delete_site_transient_update_themes', 'uawpf_clear_github_cache_on_theme_check' );

function uawpf_clear_update_cache( $upgrader, $options ) {
	if ( isset( $options['type'] ) && 'theme' === $options['type'] ) {
		delete_site_transient( 'uawpf_github_release_beta' );
		delete_site_transient( 'uawpf_github_release_stable' );
	}
}
add_action( 'upgrader_process_complete', 'uawpf_clear_update_cache', 10, 2 );
