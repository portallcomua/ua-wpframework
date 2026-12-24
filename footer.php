<?php
/**
 * Footer.
 *
 * @package UA_Framework
 */
?>
	<?php do_action( 'uawpf_before_footer' ); ?>
	<?php if ( is_active_sidebar( 'uaf-before-footer' ) ) : ?>
		<section class="uaf-before-footer">
			<div class="uaf-container"><?php dynamic_sidebar( 'uaf-before-footer' ); ?></div>
		</section>
	<?php endif; ?>

	<footer id="colophon" class="site-footer">
		<?php if ( function_exists( 'uawpf_vb_has_zone' ) && uawpf_vb_has_zone( 'footer' ) ) : ?>
			<?php uawpf_vb_render_zone( 'footer' ); ?>
		<?php else : ?>
		<?php
		$columns = max( 1, min( 4, absint( get_theme_mod( 'uaf_footer_columns', 4 ) ) ) );
		$has_footer_widgets = false;
		for ( $i = 1; $i <= $columns; $i++ ) {
			if ( is_active_sidebar( 'uaf-footer-' . $i ) ) {
				$has_footer_widgets = true;
				break;
			}
		}
		?>
		<?php if ( $has_footer_widgets ) : ?>
			<div class="uaf-container footer-widgets footer-columns-<?php echo esc_attr( $columns ); ?>">
				<?php for ( $i = 1; $i <= $columns; $i++ ) : ?>
					<div class="footer-column"><?php dynamic_sidebar( 'uaf-footer-' . $i ); ?></div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

		<div class="footer-bottom">
			<div class="uaf-container footer-bottom-inner">
				<div><?php echo wp_kses_post( get_theme_mod( 'uaf_copyright', '© ' . gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) ); ?></div>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
		</div>
		<?php endif; ?>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
