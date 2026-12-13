<?php
/**
 * Detail volného místa.
 *
 * @package dap
 */

get_header();
$dap_c = dap_company();
while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-head',
		null,
		array(
			'title'   => get_the_title(),
			'eyebrow' => __( 'Volné místo', 'dap' ),
			'lead'    => implode( ' · ', array_filter( array( get_post_meta( get_the_ID(), 'dap_uvazek', true ), get_post_meta( get_the_ID(), 'dap_misto', true ) ) ) ),
		)
	);
	?>
	<div class="wrap content prose">
		<?php the_content(); ?>
		<p><a class="btn btn--red" href="tel:<?php echo esc_attr( $dap_c['telefon'] ); ?>"><?php echo dap_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( $dap_c['tel_text'] ); ?></a></p>
	</div>
	<?php
endwhile;
get_footer();
