<?php
/**
 * Customizer controls.
 *
 * @package UA_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uaf_sanitize_checkbox( $checked ) {
	return (bool) $checked;
}

function uaf_sanitize_select( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	return array_key_exists( $value, $control->choices ) ? $value : $setting->default;
}

function uaf_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'uaf_panel',
		array(
			'title'       => __( 'UA WP Framework', 'ua-wpframework' ),
			'description' => __( 'All core theme settings in one place.', 'ua-wpframework' ),
			'priority'    => 20,
		)
	);

	$wp_customize->add_section(
		'uaf_general',
		array(
			'title' => __( 'General', 'ua-wpframework' ),
			'panel' => 'uaf_panel',
		)
	);

	$wp_customize->add_setting(
		'uaf_container_width',
		array(
			'default'           => 1200,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'uaf_container_width',
		array(
			'label'       => __( 'Container width, px', 'ua-wpframework' ),
			'section'     => 'uaf_general',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 960, 'max' => 1600, 'step' => 10 ),
		)
	);

	$wp_customize->add_setting(
		'uaf_boxed',
		array(
			'default'           => false,
			'sanitize_callback' => 'uaf_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'uaf_boxed',
		array(
			'label'   => __( 'Boxed layout', 'ua-wpframework' ),
			'section' => 'uaf_general',
			'type'    => 'checkbox',
		)
	);

	foreach (
		array(
			'uaf_primary_color' => array( __( 'Primary color', 'ua-wpframework' ), '#0057b8' ),
			'uaf_accent_color'  => array( __( 'Accent color', 'ua-wpframework' ), '#ffd700' ),
		) as $id => $data
	) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $data[1],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'   => $data[0],
					'section' => 'uaf_general',
				)
			)
		);
	}

	$wp_customize->add_section(
		'uaf_header',
		array(
			'title' => __( 'Header and menu', 'ua-wpframework' ),
			'panel' => 'uaf_panel',
		)
	);

	$wp_customize->add_setting(
		'uaf_show_topbar',
		array(
			'default'           => true,
			'sanitize_callback' => 'uaf_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'uaf_show_topbar',
		array(
			'label'   => __( 'Show top bar', 'ua-wpframework' ),
			'section' => 'uaf_header',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'uaf_header_style',
		array(
			'default'           => 'logo-left',
			'sanitize_callback' => 'uaf_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'uaf_header_style',
		array(
			'label'   => __( 'Header layout', 'ua-wpframework' ),
			'section' => 'uaf_header',
			'type'    => 'select',
			'choices' => array(
				'logo-left'   => __( 'Logo left, menu right', 'ua-wpframework' ),
				'logo-center' => __( 'Centered logo, menu below', 'ua-wpframework' ),
				'menu-left'   => __( 'Menu left, logo right', 'ua-wpframework' ),
			),
		)
	);

	$wp_customize->add_setting(
		'uaf_sticky_header',
		array(
			'default'           => true,
			'sanitize_callback' => 'uaf_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'uaf_sticky_header',
		array(
			'label'   => __( 'Sticky header', 'ua-wpframework' ),
			'section' => 'uaf_header',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'uaf_header_phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'uaf_header_phone',
		array(
			'label'   => __( 'Header phone', 'ua-wpframework' ),
			'section' => 'uaf_header',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'uaf_header_button_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'uaf_header_button_text',
		array(
			'label'   => __( 'Button text', 'ua-wpframework' ),
			'section' => 'uaf_header',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'uaf_header_button_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'uaf_header_button_url',
		array(
			'label'   => __( 'Button link', 'ua-wpframework' ),
			'section' => 'uaf_header',
			'type'    => 'url',
		)
	);

	$wp_customize->add_section(
		'uaf_homepage',
		array(
			'title'       => __( 'Homepage and hero slider', 'ua-wpframework' ),
			'description' => __( 'The slider uses published posts that have a featured image. Add a featured image to a post to make it eligible.', 'ua-wpframework' ),
			'panel'       => 'uaf_panel',
		)
	);

	$wp_customize->add_setting(
		'uaf_home_slider_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'uaf_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'uaf_home_slider_enabled',
		array(
			'label'   => __( 'Show featured-post slider on homepage', 'ua-wpframework' ),
			'section' => 'uaf_homepage',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'uaf_home_slider_count',
		array(
			'default'           => 4,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'uaf_home_slider_count',
		array(
			'label'       => __( 'Number of slides', 'ua-wpframework' ),
			'section'     => 'uaf_homepage',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 2, 'max' => 6, 'step' => 1 ),
		)
	);

	$wp_customize->add_section(
		'uaf_layout_section',
		array(
			'title' => __( 'Page layout', 'ua-wpframework' ),
			'panel' => 'uaf_panel',
		)
	);

	$wp_customize->add_setting(
		'uaf_layout',
		array(
			'default'           => 'right-sidebar',
			'sanitize_callback' => 'uaf_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'uaf_layout',
		array(
			'label'   => __( 'Default layout', 'ua-wpframework' ),
			'section' => 'uaf_layout_section',
			'type'    => 'radio',
			'choices' => array(
				'full-width'    => __( 'Full width', 'ua-wpframework' ),
				'left-sidebar'  => __( 'Left sidebar', 'ua-wpframework' ),
				'right-sidebar' => __( 'Right sidebar', 'ua-wpframework' ),
				'two-sidebars'  => __( 'Two sidebars', 'ua-wpframework' ),
			),
		)
	);

	$wp_customize->add_setting(
		'uaf_excerpt_length',
		array(
			'default'           => 28,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'uaf_excerpt_length',
		array(
			'label'       => __( 'Blog excerpt length', 'ua-wpframework' ),
			'section'     => 'uaf_layout_section',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 10, 'max' => 100 ),
		)
	);

	$wp_customize->add_section(
		'uaf_footer',
		array(
			'title' => __( 'Footer', 'ua-wpframework' ),
			'panel' => 'uaf_panel',
		)
	);

	$wp_customize->add_setting(
		'uaf_footer_columns',
		array(
			'default'           => '4',
			'sanitize_callback' => 'uaf_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'uaf_footer_columns',
		array(
			'label'   => __( 'Number of columns', 'ua-wpframework' ),
			'section' => 'uaf_footer',
			'type'    => 'select',
			'choices' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
		)
	);

	$wp_customize->add_setting(
		'uaf_copyright',
		array(
			'default'           => '© ' . gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ),
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'uaf_copyright',
		array(
			'label'   => __( 'Copyright text', 'ua-wpframework' ),
			'section' => 'uaf_footer',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_section(
		'uaf_code',
		array(
			'title' => __( 'Additional code', 'ua-wpframework' ),
			'panel' => 'uaf_panel',
		)
	);

	$wp_customize->add_setting(
		'uaf_custom_css',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_strip_all_tags',
		)
	);
	$wp_customize->add_control(
		'uaf_custom_css',
		array(
			'label'       => __( 'Custom CSS', 'ua-wpframework' ),
			'description' => __( 'Without <style> tags.', 'ua-wpframework' ),
			'section'     => 'uaf_code',
			'type'        => 'textarea',
		)
	);
}
add_action( 'customize_register', 'uaf_customize_register' );

function uaf_custom_css_output() {
	$css = get_theme_mod( 'uaf_custom_css', '' );
	if ( $css ) {
		echo '<style id="uaf-custom-css">' . wp_strip_all_tags( $css ) . '</style>';
	}
}
add_action( 'wp_head', 'uaf_custom_css_output', 99 );
