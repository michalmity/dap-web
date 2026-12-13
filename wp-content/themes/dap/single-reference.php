<?php
/**
 * Detail reference.
 *
 * @package dap
 */

get_header();
while ( have_posts() ) :
	the_post();
	$dap_cat  = get_the_terms( get_the_ID(), 'druh_prace' );
	$dap_meta = array(
		__( 'Místo', 'dap' )    => get_post_meta( get_the_ID(), 'dap_misto', true ),
		__( 'Rok', 'dap' )      => get_post_meta( get_the_ID(), 'dap_rok', true ),
		__( 'Investor', 'dap' ) => get_post_meta( get_the_ID(), 'dap_investor', true ),
		__( 'Rozsah', 'dap' )   => get_post_meta( get_the_ID(), 'dap_rozsah', true ),
	);
	get_template_part(
		'template-parts/page-head',
		null,
		array(
			'title'   => get_the_title(),
			'eyebrow' => $dap_cat && ! is_wp_error( $dap_cat ) ? $dap_cat[0]->name : __( 'Reference', 'dap' ),
		)
	);
	?>
	<div class="wrap content ref-detail">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="ref-detail__img"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>
		<div class="ref-detail__body">
			<dl class="facts">
				<?php foreach ( array_filter( $dap_meta ) as $label => $value ) : ?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<div class="prose"><?php the_content(); ?></div>
			<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'reference' ) ); ?>"><?php esc_html_e( 'Všechny reference', 'dap' ); ?><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
	</div>
	<?php
endwhile;
get_footer();
