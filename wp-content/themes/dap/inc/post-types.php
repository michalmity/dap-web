<?php
/**
 * Vlastní typy obsahu: Reference a Volná místa.
 *
 * Pozn.: typy obsahu jsou kvůli jednoduchosti v šabloně. Pokud by se šablona
 * někdy měnila, přesunout tento soubor do mu-plugins, aby obsah nezmizel.
 *
 * @package dap
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'reference',
			array(
				'labels'        => array(
					'name'          => __( 'Reference', 'dap' ),
					'singular_name' => __( 'Reference', 'dap' ),
					'add_new_item'  => __( 'Přidat referenci', 'dap' ),
					'edit_item'     => __( 'Upravit referenci', 'dap' ),
					'all_items'     => __( 'Všechny reference', 'dap' ),
				),
				'public'        => true,
				'has_archive'   => 'reference',
				'rewrite'       => array(
					'slug'       => 'reference',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-format-gallery',
				'menu_position' => 20,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
				'show_in_rest'  => true,
			)
		);

		register_taxonomy(
			'druh_prace',
			array( 'reference' ),
			array(
				'labels'            => array(
					'name'          => __( 'Druh práce', 'dap' ),
					'singular_name' => __( 'Druh práce', 'dap' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'reference/druh' ),
			)
		);

		register_post_type(
			'volne_misto',
			array(
				'labels'        => array(
					'name'          => __( 'Volná místa', 'dap' ),
					'singular_name' => __( 'Volné místo', 'dap' ),
					'add_new_item'  => __( 'Přidat volné místo', 'dap' ),
					'edit_item'     => __( 'Upravit volné místo', 'dap' ),
				),
				'public'        => true,
				'has_archive'   => 'kariera',
				'rewrite'       => array(
					'slug'       => 'kariera',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-groups',
				'menu_position' => 21,
				'supports'      => array( 'title', 'editor', 'excerpt' ),
				'show_in_rest'  => true,
			)
		);
	}
);

// Výchozí druhy práce při aktivaci šablony.
add_action(
	'after_switch_theme',
	static function () {
		foreach ( array( 'Dlažba', 'Asfalt', 'Údržba' ) as $term ) {
			if ( ! term_exists( $term, 'druh_prace' ) ) {
				wp_insert_term( $term, 'druh_prace' );
			}
		}
		flush_rewrite_rules();
	}
);
