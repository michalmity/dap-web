<?php
/**
 * Patička webu.
 *
 * @package dap
 */

$dap_c = dap_company();
?>
</main>

<footer id="kontakt" class="site-footer">
	<div class="wrap">
		<div class="site-footer__cols">
			<div class="site-footer__col site-footer__col--wide">
				<span class="site-footer__brand"><?php echo esc_html( $dap_c['nazev'] ); ?></span>
				<p class="icon-line">
					<?php echo dap_icon( 'pin', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span><?php echo esc_html( $dap_c['ulice'] ); ?><br><?php echo esc_html( $dap_c['mesto'] ); ?></span>
				</p>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__title"><?php esc_html_e( 'Kontakt', 'dap' ); ?></span>
				<a class="icon-line" href="tel:<?php echo esc_attr( $dap_c['telefon'] ); ?>">
					<?php echo dap_icon( 'phone', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php echo esc_html( $dap_c['tel_text'] ); ?>
				</a>
				<a class="icon-line" href="mailto:<?php echo esc_attr( antispambot( $dap_c['email'] ) ); ?>">
					<?php echo dap_icon( 'mail', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php echo esc_html( antispambot( $dap_c['email'] ) ); ?>
				</a>
			</div>
			<div class="site-footer__col">
				<span class="site-footer__title"><?php esc_html_e( 'Firma', 'dap' ); ?></span>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'site-footer__menu',
						'depth'          => 1,
						'fallback_cb'    => static function () {
							echo '<ul class="site-footer__menu">';
							foreach ( array( 'certifikaty' => 'Certifikáty', 'politika-ims' => 'Politika IMS', 'zverejneni' => 'Zveřejnění' ) as $slug => $label ) {
								printf( '<li><a href="%s">%s</a></li>', esc_url( dap_page_url( $slug ) ), esc_html( $label ) );
							}
							echo '</ul>';
						},
					)
				);
				?>
			</div>
		</div>
		<div class="site-footer__bottom">
			<span>© <?php echo esc_html( $dap_c['nazev'] ); ?> · IČO <?php echo esc_html( $dap_c['ico'] ); ?></span>
			<span class="site-footer__slogan"><?php echo esc_html( $dap_c['heslo'] ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
