<?php
/**
 * Stránka Kontakt (slug „kontakt“). Údaje z dap_company(), text stránky z editoru pod nimi.
 *
 * @package dap
 */

get_header();
$dap_c   = dap_company();
$dap_map = 'https://mapy.cz/zakladni?q=' . rawurlencode( $dap_c['ulice'] . ', ' . $dap_c['mesto'] );
while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-head',
		null,
		array(
			'title' => get_the_title(),
			'lead'  => __( 'Zavolejte nebo napište, ozveme se ještě ten den.', 'dap' ),
		)
	);
	?>
	<div class="wrap content">
		<div class="contact">
			<a class="contact__card" href="tel:<?php echo esc_attr( $dap_c['telefon'] ); ?>">
				<?php echo dap_icon( 'phone', 28 ); // phpcs:ignore ?>
				<span class="contact__label"><?php esc_html_e( 'Telefon', 'dap' ); ?></span>
				<span class="contact__value"><?php echo esc_html( $dap_c['tel_text'] ); ?></span>
			</a>
			<a class="contact__card" href="mailto:<?php echo esc_attr( antispambot( $dap_c['email'] ) ); ?>">
				<?php echo dap_icon( 'mail', 28 ); // phpcs:ignore ?>
				<span class="contact__label"><?php esc_html_e( 'E-mail', 'dap' ); ?></span>
				<span class="contact__value"><?php echo esc_html( antispambot( $dap_c['email'] ) ); ?></span>
			</a>
			<a class="contact__card" href="<?php echo esc_url( $dap_map ); ?>" target="_blank" rel="noopener">
				<?php echo dap_icon( 'pin', 28 ); // phpcs:ignore ?>
				<span class="contact__label"><?php esc_html_e( 'Sídlo', 'dap' ); ?></span>
				<span class="contact__value"><?php echo esc_html( $dap_c['ulice'] ); ?>, <?php echo esc_html( $dap_c['mesto'] ); ?></span>
				<span class="contact__more"><?php esc_html_e( 'Zobrazit na mapě', 'dap' ); ?><?php echo dap_icon( 'arrow-right', 16 ); // phpcs:ignore ?></span>
			</a>
		</div>

		<dl class="facts contact__facts">
			<div><dt><?php esc_html_e( 'Firma', 'dap' ); ?></dt><dd><?php echo esc_html( $dap_c['nazev'] ); ?></dd></div>
			<div><dt>IČO</dt><dd><?php echo esc_html( $dap_c['ico'] ); ?></dd></div>
		</dl>

		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="prose contact__text"><?php the_content(); ?></div>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
