<?php
/**
 * Smart Color System: accessible design tokens and palettes.
 *
 * @package UA_WP_Framework
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function uawpf_color_defaults() {
	return array( 'primary' => '#0057b8', 'accent' => '#ffd700', 'secondary' => '#263746', 'text' => '#20252b', 'muted' => '#66717d', 'background' => '#f5f7f9', 'surface' => '#ffffff', 'border' => '#e3e7eb', 'primary_contrast' => '#ffffff', 'accent_contrast' => '#20252b', 'manual' => array() );
}
function uawpf_color_hex( $value, $fallback ) {
	$value = sanitize_hex_color( $value );
	return $value ? $value : $fallback;
}
function uawpf_color_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );
	return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}
function uawpf_color_luminance( $hex ) {
	$rgb = uawpf_color_rgb( $hex ); $out = array();
	foreach ( $rgb as $v ) { $v /= 255; $out[] = $v <= .04045 ? $v / 12.92 : pow( ( $v + .055 ) / 1.055, 2.4 ); }
	return .2126 * $out[0] + .7152 * $out[1] + .0722 * $out[2];
}
function uawpf_color_contrast( $a, $b ) {
	$l1 = uawpf_color_luminance( $a ); $l2 = uawpf_color_luminance( $b );
	return ( max( $l1, $l2 ) + .05 ) / ( min( $l1, $l2 ) + .05 );
}
function uawpf_color_mix( $a, $b, $ratio ) {
	$x = uawpf_color_rgb( $a ); $y = uawpf_color_rgb( $b ); $o = array();
	for ( $i = 0; $i < 3; $i++ ) { $o[] = str_pad( dechex( (int) round( $x[$i] * ( 1 - $ratio ) + $y[$i] * $ratio ) ), 2, '0', STR_PAD_LEFT ); }
	return '#' . implode( '', $o );
}
function uawpf_color_derive( $primary ) {
	$accent = uawpf_color_mix( $primary, '#ffb000', .55 );
	$surface = '#ffffff'; $background = '#f5f7f9';
	$text = uawpf_color_contrast( '#20252b', $background ) >= 4.5 ? '#20252b' : '#111111';
	$primary_contrast = uawpf_color_contrast( $primary, '#ffffff' ) >= uawpf_color_contrast( $primary, '#111111' ) ? '#ffffff' : '#111111';
	$accent_contrast = uawpf_color_contrast( $accent, '#ffffff' ) >= uawpf_color_contrast( $accent, '#111111' ) ? '#ffffff' : '#111111';
	return array( 'primary' => $primary, 'accent' => $accent, 'secondary' => uawpf_color_mix( $primary, '#17212b', .65 ), 'text' => $text, 'muted' => '#66717d', 'background' => $background, 'surface' => $surface, 'border' => '#e3e7eb', 'primary_contrast' => $primary_contrast, 'accent_contrast' => $accent_contrast );
}
function uawpf_color_options() {
	$saved = get_option( 'uawpf_color_system', array() ); $base = uawpf_color_defaults();
	$saved = wp_parse_args( is_array( $saved ) ? $saved : array(), $base );
	$derived = uawpf_color_derive( uawpf_color_hex( $saved['primary'], $base['primary'] ) );
	foreach ( $derived as $key => $value ) {
		if ( empty( $saved['manual'][ $key ] ) ) { $saved[ $key ] = $value; }
		else { $saved[ $key ] = uawpf_color_hex( $saved[ $key ], $value ); }
	}
	return $saved;
}
function uawpf_color_register_menu() {
	add_theme_page( __( 'Smart Color System', 'ua-wpframework' ), __( 'Smart Color System', 'ua-wpframework' ), 'edit_theme_options', 'uawpf-color-system', 'uawpf_color_admin_page' );
}
add_action( 'admin_menu', 'uawpf_color_register_menu', 30 );
function uawpf_color_admin_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
	$colors = uawpf_color_options();
	$palettes = array(
		'blue' => array( '#0057b8', '#ff9f1c' ), 'mono' => array( '#222222', '#777777' ), 'yellow' => array( '#202020', '#ffd400' ),
		'red' => array( '#c62828', '#ffffff' ), 'ocean' => array( '#075985', '#f97316' ), 'green' => array( '#166534', '#84cc16' ),
		'dark' => array( '#111827', '#38bdf8' ), 'violet' => array( '#6d28d9', '#f0abfc' ),
	);
	?>
	<div class="wrap uawpf-color-admin"><h1><?php esc_html_e( 'Smart Color System', 'ua-wpframework' ); ?></h1>
	<p><?php esc_html_e( 'Choose a palette or set every design token manually. Manual values are preserved when the primary color changes.', 'ua-wpframework' ); ?></p>
	<form method="post" action="options.php"><?php settings_fields( 'uawpf_color_group' ); ?>
	<table class="form-table"><tr><th><label for="uawpf-palette"><?php esc_html_e( 'Palette', 'ua-wpframework' ); ?></label></th><td><select id="uawpf-palette"><option value=""><?php esc_html_e( 'Custom', 'ua-wpframework' ); ?></option><?php foreach ( $palettes as $key => $pair ) : ?><option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( ucfirst( $key ) ); ?></option><?php endforeach; ?></select></td></tr>
	<?php foreach ( array( 'primary' => 'Primary', 'accent' => 'Accent', 'secondary' => 'Secondary', 'text' => 'Text', 'muted' => 'Muted text', 'background' => 'Background', 'surface' => 'Surface', 'border' => 'Border' ) as $key => $label ) : ?>
	<tr><th><label for="uawpf-color-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th><td><input class="uawpf-color-input" id="uawpf-color-<?php echo esc_attr( $key ); ?>" type="color" name="uawpf_color_system[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $colors[ $key ] ); ?>" data-key="<?php echo esc_attr( $key ); ?>"> <label><input type="checkbox" name="uawpf_color_system[manual][<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( ! empty( $colors['manual'][ $key ] ) ); ?>> <?php esc_html_e( 'Lock manual value', 'ua-wpframework' ); ?></label></td></tr>
	<?php endforeach; ?></table>
	<p><button type="button" class="button" id="uawpf-color-reset"><?php esc_html_e( 'Recalculate unlocked colors', 'ua-wpframework' ); ?></button> <button type="button" class="button" id="uawpf-color-logo"><?php esc_html_e( 'Use logo dominant color', 'ua-wpframework' ); ?></button></p>
	<div class="uawpf-color-preview"><h2><?php esc_html_e( 'Live preview', 'ua-wpframework' ); ?></h2><div class="preview-card"><h3><?php esc_html_e( 'Your website design', 'ua-wpframework' ); ?></h3><p><?php esc_html_e( 'Preview of headings, text, links and buttons with the selected palette.', 'ua-wpframework' ); ?></p><button type="button"><?php esc_html_e( 'Primary button', 'ua-wpframework' ); ?></button> <a href="#"><?php esc_html_e( 'Example link', 'ua-wpframework' ); ?></a></div></div>
	<?php submit_button( __( 'Save colors', 'ua-wpframework' ) ); ?></form></div>
	<script>
	(function(){const root=document.querySelector('.uawpf-color-admin');if(!root)return;const inputs=[...root.querySelectorAll('.uawpf-color-input')],palettes=<?php echo wp_json_encode( $palettes ); ?>;const preview=root.querySelector('.preview-card');function paint(){const c={};inputs.forEach(i=>c[i.dataset.key]=i.value);preview.style.setProperty('--p',c.primary);preview.style.setProperty('--a',c.accent);preview.style.setProperty('--t',c.text);preview.style.setProperty('--s',c.surface);preview.style.setProperty('--b',c.border);preview.style.background=c.surface;preview.style.color=c.text;preview.querySelector('button').style.background=c.primary;preview.querySelector('button').style.color='#fff';preview.querySelector('a').style.color=c.primary;}inputs.forEach(i=>i.addEventListener('input',()=>{if(i.dataset.key==='primary'){const locked=k=>!!root.querySelector('[name="uawpf_color_system[manual]['+k+']"]')?.checked;const mix=(a,b,t)=>{const x=a.match(/[0-9a-f]{2}/gi).map(v=>parseInt(v,16)),y=b.match(/[0-9a-f]{2}/gi).map(v=>parseInt(v,16));return '#'+x.map((v,n)=>Math.round(v*(1-t)+y[n]*t).toString(16).padStart(2,'0')).join('')};const ac=inputs.find(x=>x.dataset.key==='accent'),se=inputs.find(x=>x.dataset.key==='secondary');if(!locked('accent'))ac.value=mix(i.value,'#ffb000',.55);if(!locked('secondary'))se.value=mix(i.value,'#17212b',.65);}paint();}));root.querySelector('#uawpf-palette').addEventListener('change',e=>{const p=palettes[e.target.value];if(!p)return;const locked=k=>!!root.querySelector('[name="uawpf_color_system[manual]['+k+']"]')?.checked;const primary=inputs.find(i=>i.dataset.key==='primary'),accent=inputs.find(i=>i.dataset.key==='accent');if(!locked('primary'))primary.value=p[0];if(!locked('accent'))accent.value=p[1];inputs.forEach(i=>{const k=i.dataset.key;if(!locked(k)&&!['primary','accent'].includes(k))i.value=k==='text'?'#20252b':k==='surface'?'#ffffff':k==='background'?'#f5f7f9':k==='border'?'#e3e7eb':k==='muted'?'#66717d':p[0];});paint();});root.querySelector('#uawpf-color-reset').onclick=()=>{const p=inputs.find(i=>i.dataset.key==='primary').value;inputs.forEach(i=>{const lock=root.querySelector('[name="uawpf_color_system[manual]['+i.dataset.key+']"]');if(lock&&!lock.checked&&i.dataset.key!=='primary')i.value=i.dataset.key==='accent'?'#ffb000':i.dataset.key==='text'?'#20252b':i.dataset.key==='surface'?'#fff':i.dataset.key==='background'?'#f5f7f9':i.dataset.key==='border'?'#e3e7eb':p;});paint();};root.querySelector('#uawpf-color-logo').onclick=()=>{const fd=new FormData();fd.append('action','uawpf_color_logo_sample');fd.append('nonce','<?php echo esc_js( wp_create_nonce( 'uawpf_color_logo_sample' ) ); ?>');fetch(ajaxurl,{method:'POST',body:fd}).then(r=>r.json()).then(r=>{if(!r.success)throw new Error(r.data?.message||'Logo sampling failed');const p=inputs.find(i=>i.dataset.key==='primary');const lock=root.querySelector('[name="uawpf_color_system[manual][primary]"]');if(lock&&lock.checked)throw new Error('<?php echo esc_js( __( 'Unlock the primary color before applying the logo color.', 'ua-wpframework' ) ); ?>');p.value=r.data.color;p.dispatchEvent(new Event('input'));}).catch(e=>alert(e.message));};paint();})();
	</script>
	<style>.uawpf-color-preview{max-width:620px;padding:16px;background:#f0f0f1}.preview-card{padding:24px;border:1px solid var(--b,#ddd);border-radius:12px}.preview-card button{padding:10px 18px;border:0;border-radius:6px}</style>
	<?php
}
function uawpf_color_register_settings() {
	register_setting( 'uawpf_color_group', 'uawpf_color_system', array( 'sanitize_callback' => 'uawpf_color_sanitize' ) );
}
add_action( 'admin_init', 'uawpf_color_register_settings' );
function uawpf_color_sanitize( $input ) {
	$old = uawpf_color_options(); $input = is_array( $input ) ? $input : array(); $out = $old;
	foreach ( array( 'primary','accent','secondary','text','muted','background','surface','border' ) as $key ) {
		if ( isset( $input[ $key ] ) ) { $out[ $key ] = uawpf_color_hex( $input[ $key ], $old[ $key ] ); }
	}
	$out['manual'] = array();
	if ( ! empty( $input['manual'] ) && is_array( $input['manual'] ) ) { foreach ( $input['manual'] as $key => $locked ) { if ( in_array( $key, array( 'primary','accent','secondary','text','muted','background','surface','border' ), true ) && $locked ) { $out['manual'][ $key ] = 1; } } }
	$derived = uawpf_color_derive( $out['primary'] );
	foreach ( $derived as $key => $value ) { if ( empty( $out['manual'][ $key ] ) && ! in_array( $key, array( 'primary' ), true ) ) { $out[ $key ] = $value; } }
	return $out;
}
function uawpf_color_frontend_tokens() {
	$c = uawpf_color_options();
	$css = ':root{--uaf-primary:' . esc_attr( $c['primary'] ) . ';--uaf-primary-contrast:' . esc_attr( $c['primary_contrast'] ) . ';--uaf-accent:' . esc_attr( $c['accent'] ) . ';--uaf-accent-contrast:' . esc_attr( $c['accent_contrast'] ) . ';--uaf-secondary:' . esc_attr( $c['secondary'] ) . ';--uaf-text:' . esc_attr( $c['text'] ) . ';--uaf-muted:' . esc_attr( $c['muted'] ) . ';--uaf-bg:' . esc_attr( $c['background'] ) . ';--uaf-surface:' . esc_attr( $c['surface'] ) . ';--uaf-border:' . esc_attr( $c['border'] ) . ';}';
	wp_add_inline_style( 'uaf-main', $css );
}
add_action( 'wp_enqueue_scripts', 'uawpf_color_frontend_tokens', 30 );

function uawpf_color_logo_sample() {
	if ( ! current_user_can( 'edit_theme_options' ) || ! check_ajax_referer( 'uawpf_color_logo_sample', 'nonce', false ) ) { wp_send_json_error( array( 'message' => __( 'Permission check failed.', 'ua-wpframework' ) ), 403 ); }
	$logo_id = absint( get_theme_mod( 'custom_logo' ) ); $path = $logo_id ? get_attached_file( $logo_id ) : '';
	if ( ! $path || ! file_exists( $path ) || ! function_exists( 'imagecreatefromstring' ) ) { wp_send_json_error( array( 'message' => __( 'Set a logo first and ensure the server supports GD image processing.', 'ua-wpframework' ) ) ); }
	$raw = file_get_contents( $path ); $image = $raw ? @imagecreatefromstring( $raw ) : false;
	if ( ! $image ) { wp_send_json_error( array( 'message' => __( 'The logo format could not be read.', 'ua-wpframework' ) ) ); }
	if ( ! imageistruecolor( $image ) && function_exists( 'imagepalettetotruecolor' ) ) { imagepalettetotruecolor( $image ); }
	$w = imagesx( $image ); $h = imagesy( $image ); $step = max( 1, (int) floor( max( $w, $h ) / 80 ) ); $counts = array();
	for ( $y = 0; $y < $h; $y += $step ) { for ( $x = 0; $x < $w; $x += $step ) { $rgb = imagecolorat( $image, $x, $y ); $alpha = ( $rgb >> 24 ) & 0x7F; if ( $alpha > 64 ) { continue; } $r = ( $rgb >> 16 ) & 255; $g = ( $rgb >> 8 ) & 255; $b = $rgb & 255; if ( max( $r, $g, $b ) > 245 && min( $r, $g, $b ) > 225 ) { continue; } $key = sprintf( '#%02x%02x%02x', min( 255, (int) ( round( $r / 32 ) * 32 ) ), min( 255, (int) ( round( $g / 32 ) * 32 ) ), min( 255, (int) ( round( $b / 32 ) * 32 ) ) ); $counts[ $key ] = ( $counts[ $key ] ?? 0 ) + 1; } }
	imagedestroy( $image ); if ( empty( $counts ) ) { wp_send_json_error( array( 'message' => __( 'No usable dominant color was found.', 'ua-wpframework' ) ) ); }
	arsort( $counts ); $color = sanitize_hex_color( key( $counts ) ); wp_send_json_success( array( 'color' => $color ) );
}
add_action( 'wp_ajax_uawpf_color_logo_sample', 'uawpf_color_logo_sample' );
