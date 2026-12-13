<?php
/**
 * Nastavení šablony, menu, načítání stylů a skriptů, úklid hlavičky.
 *
 * @package dap
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'dap', DAP_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );

		// Reference: široká karta do posuvníku a menší náhled do výpisu.
		add_image_size( 'dap-karta', 1040, 760, true );
		add_image_size( 'dap-nahled', 720, 480, true );

		register_nav_menus(
			array(
				'primary' => __( 'Hlavní menu', 'dap' ),
				'footer'  => __( 'Patička – Firma', 'dap' ),
			)
		);
	}
);

/**
 * Písmo Barlow je přímo v šabloně, takže se nic nenačítá z Google (GDPR).
 * Nadpisy 800, logo 900, text 400/500/700.
 */
add_action(
	'wp_head',
	static function () {
		foreach ( array( 400, 800 ) as $weight ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( DAP_URI . '/assets/fonts/barlow-' . $weight . '.woff2' )
			);
		}
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( DAP_URI . '/assets/img/favicon.svg' ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( DAP_URI . '/assets/img/apple-touch-icon.png' ) );
		echo '<meta name="theme-color" content="#1F2C6E">' . "\n";
	},
	1
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ver = static fn( $rel ) => DAP_VERSION . '.' . (string) filemtime( DAP_DIR . $rel );

		wp_enqueue_style( 'dap-main', DAP_URI . '/assets/css/main.css', array(), $ver( '/assets/css/main.css' ) );

		wp_enqueue_script(
			'dap-logo-cube',
			DAP_URI . '/assets/js/logo-cube.js',
			array(),
			$ver( '/assets/js/logo-cube.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		wp_enqueue_script(
			'dap-site',
			DAP_URI . '/assets/js/site.js',
			array(),
			$ver( '/assets/js/site.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		// Bloková knihovna Gutenbergu se na webu skoro nepoužívá; necháme ji jen tam, kde je obsah z editoru.
		if ( is_front_page() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
		}
	}
);

// Úklid <head>: emoji, RSD, generator, oEmbed discovery.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
add_filter( 'emoji_svg_url', '__return_false' );
