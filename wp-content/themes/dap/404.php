<?php
/**
 * Stránka nenalezena.
 *
 * @package dap
 */

get_header();
get_template_part(
	'template-parts/page-head',
	null,
	array(
		'title'   => __( 'Tady chodník končí', 'dap' ),
		'eyebrow' => '404',
		'lead'    => __( 'Stránka, kterou hledáte, neexistuje nebo se přestěhovala.', 'dap' ),
	)
);
?>
<div class="wrap content">
	<a class="btn btn--navy" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Zpět na úvod', 'dap' ); ?><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></a>
</div>
<?php
get_footer();
