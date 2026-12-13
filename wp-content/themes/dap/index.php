<?php
/**
 * Záložní šablona (výpisy, vyhledávání).
 *
 * @package dap
 */

get_header();
get_template_part( 'template-parts/page-head', null, array( 'title' => wp_strip_all_tags( get_the_archive_title() ? get_the_archive_title() : get_bloginfo( 'name' ) ) ) );
?>
<div class="wrap content">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'list-item' ); ?>>
				<h2 class="list-item__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nic jsme nenašli.', 'dap' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
