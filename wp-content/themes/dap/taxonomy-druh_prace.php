<?php
/**
 * Výpis referencí s filtrem podle druhu práce.
 *
 * @package dap
 */

get_header();
get_template_part(
	'template-parts/page-head',
	null,
	array(
		'title' => __( 'Reference', 'dap' ),
		'lead'  => __( 'Výběr staveb, které jsme v Praze postavili nebo opravili.', 'dap' ),
	)
);
$dap_terms   = get_terms( array( 'taxonomy' => 'druh_prace', 'hide_empty' => true ) );
$dap_current = get_queried_object() instanceof WP_Term ? get_queried_object()->term_id : 0;
?>
<div class="wrap content">
	<?php if ( $dap_terms && ! is_wp_error( $dap_terms ) ) : ?>
		<nav class="chips" aria-label="<?php esc_attr_e( 'Druh práce', 'dap' ); ?>">
			<a class="chip<?php echo $dap_current ? '' : ' is-active'; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'reference' ) ); ?>"><?php esc_html_e( 'Vše', 'dap' ); ?></a>
			<?php foreach ( $dap_terms as $t ) : ?>
				<a class="chip<?php echo $dap_current === $t->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<ul class="ref-grid">
			<?php
			$dap_i = 0;
			while ( have_posts() ) :
				the_post();
				$dap_cat = get_the_terms( get_the_ID(), 'druh_prace' );
				?>
				<li>
					<a class="ref-card ref-card--<?php echo 0 === $dap_i++ % 2 ? 'blue' : 'red'; ?>" href="<?php the_permalink(); ?>">
						<?php the_post_thumbnail( 'dap-nahled', array( 'loading' => 'lazy' ) ); ?>
						<span class="ref-card__plus" aria-hidden="true"><?php echo dap_icon( 'plus', 16 ); // phpcs:ignore ?></span>
						<span class="ref-card__overlay">
							<?php if ( $dap_cat && ! is_wp_error( $dap_cat ) ) : ?>
								<span class="ref-card__cat"><?php echo esc_html( $dap_cat[0]->name ); ?></span>
							<?php endif; ?>
							<span class="ref-card__title"><?php the_title(); ?></span>
						</span>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php // Dokud v administraci nejsou žádné reference, ukážeme ukázkové (stejné jako na úvodu). ?>
		<ul class="ref-grid">
			<?php foreach ( dap_reference_slides() as $s ) : ?>
				<li>
					<span class="ref-card ref-card--<?php echo esc_attr( $s['tone'] ); ?>" tabindex="0">
						<img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" loading="lazy">
						<span class="ref-card__overlay">
							<span class="ref-card__cat"><?php echo esc_html( $s['kategorie'] ); ?></span>
							<span class="ref-card__title"><?php echo esc_html( $s['nazev'] ); ?></span>
						</span>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
<?php
get_footer();
