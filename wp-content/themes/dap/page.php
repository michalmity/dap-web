<?php
/**
 * Obecná stránka (Služby, O nás, Certifikáty…). Obsah z editoru.
 *
 * @package dap
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head', null, array( 'title' => get_the_title() ) );
	?>
	<div class="wrap content prose">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;
get_footer();
