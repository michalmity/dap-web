<?php
/**
 * Záhlaví podstránky (nadpis + případný perex).
 *
 * @package dap
 * @var array $args { title, eyebrow, lead }
 */

$args = wp_parse_args( $args ?? array(), array( 'title' => '', 'eyebrow' => '', 'lead' => '' ) );
?>
<header class="page-head">
	<div class="wrap">
		<?php if ( $args['eyebrow'] ) : ?>
			<p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="page-head__title"><?php echo esc_html( $args['title'] ); ?></h1>
		<?php if ( $args['lead'] ) : ?>
			<p class="page-head__lead"><?php echo esc_html( $args['lead'] ); ?></p>
		<?php endif; ?>
	</div>
</header>
