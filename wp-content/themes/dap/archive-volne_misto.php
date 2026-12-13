<?php
/**
 * Kariéra – výpis volných míst.
 *
 * @package dap
 */

get_header();
get_template_part(
	'template-parts/page-head',
	null,
	array(
		'title' => __( 'Kariéra', 'dap' ),
		'lead'  => __( 'Stálá práce v Praze, vlastní parta a pět týdnů dovolené.', 'dap' ),
	)
);
$dap_c = dap_company();
?>
<div class="wrap content">
	<?php if ( have_posts() ) : ?>
		<ul class="jobs">
			<?php
			while ( have_posts() ) :
				the_post();
				$dap_info = array_filter( array( get_post_meta( get_the_ID(), 'dap_uvazek', true ), get_post_meta( get_the_ID(), 'dap_misto', true ) ) );
				?>
				<li>
					<a class="job" href="<?php the_permalink(); ?>">
						<span class="job__title"><?php the_title(); ?></span>
						<?php if ( $dap_info ) : ?>
							<span class="job__meta"><?php echo esc_html( implode( ' · ', $dap_info ) ); ?></span>
						<?php endif; ?>
						<?php echo dap_icon( 'arrow-right', 22 ); // phpcs:ignore ?>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php else : ?>
		<p><?php esc_html_e( 'Momentálně nemáme vypsané žádné místo. Šikovné dlaždiče a asfaltéry ale bereme vždycky – zavolejte nám.', 'dap' ); ?></p>
	<?php endif; ?>
	<p class="jobs__contact"><?php esc_html_e( 'Ozvěte se:', 'dap' ); ?> <a href="tel:<?php echo esc_attr( $dap_c['telefon'] ); ?>"><?php echo esc_html( $dap_c['tel_text'] ); ?></a> · <a href="mailto:<?php echo esc_attr( antispambot( $dap_c['email'] ) ); ?>"><?php echo esc_html( antispambot( $dap_c['email'] ) ); ?></a></p>
</div>
<?php
get_footer();
