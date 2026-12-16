<?php
/**
 * Hlavička webu.
 *
 * @package dap
 */

$dap_c = dap_company();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#obsah"><?php esc_html_e( 'Přeskočit na obsah', 'dap' ); ?></a>

<header class="site-header">
	<div class="wrap site-header__inner">
		<?php get_template_part( 'template-parts/logo-cube' ); ?>

		<a class="site-header__call" href="tel:<?php echo esc_attr( $dap_c['telefon'] ); ?>" aria-label="<?php esc_attr_e( 'Zavolat', 'dap' ); ?>">
			<?php echo dap_icon( 'phone', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="hlavni-menu" aria-label="<?php esc_attr_e( 'Menu', 'dap' ); ?>">
			<?php echo dap_icon( 'menu', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</button>

		<nav id="hlavni-menu" class="site-nav" aria-label="<?php esc_attr_e( 'Hlavní menu', 'dap' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'dap-menu',
					'depth'          => 1,
					'fallback_cb'    => 'dap_fallback_menu',
				)
			);
			?>
			<a class="btn btn--red site-nav__contact" href="<?php echo esc_url( dap_page_url( 'kontakt', '#kontakt' ) ); ?>"><?php esc_html_e( 'Kontakt', 'dap' ); ?></a>
		</nav>
	</div>
</header>

<main id="obsah">
