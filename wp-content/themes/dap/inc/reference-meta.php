<?php
/**
 * Doplňující údaje u reference (místo, rok, investor, rozsah) a u volného místa
 * (úvazek, místo výkonu). Jednoduchý metabox bez ACF.
 *
 * @package dap
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pole metaboxů podle typu obsahu.
 *
 * @return array<string, array<string, string>>
 */
function dap_meta_fields() {
	return array(
		'reference'   => array(
			'dap_misto'    => __( 'Místo (ulice, Praha X)', 'dap' ),
			'dap_rok'      => __( 'Rok dokončení', 'dap' ),
			'dap_investor' => __( 'Investor', 'dap' ),
			'dap_rozsah'   => __( 'Rozsah (např. 1 200 m²)', 'dap' ),
		),
		'volne_misto' => array(
			'dap_uvazek' => __( 'Úvazek (např. plný, HPP)', 'dap' ),
			'dap_misto'  => __( 'Místo výkonu', 'dap' ),
		),
	);
}

add_action(
	'init',
	static function () {
		foreach ( dap_meta_fields() as $type => $fields ) {
			foreach ( array_keys( $fields ) as $key ) {
				register_post_meta(
					$type,
					$key,
					array(
						'type'              => 'string',
						'single'            => true,
						'show_in_rest'      => true,
						'sanitize_callback' => 'sanitize_text_field',
						'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
					)
				);
			}
		}
	}
);

add_action(
	'add_meta_boxes',
	static function () {
		foreach ( array_keys( dap_meta_fields() ) as $type ) {
			add_meta_box( 'dap_udaje', __( 'Údaje', 'dap' ), 'dap_render_meta_box', $type, 'side', 'high' );
		}
	}
);

/**
 * Vykreslí metabox.
 *
 * @param WP_Post $post Příspěvek.
 */
function dap_render_meta_box( $post ) {
	wp_nonce_field( 'dap_meta', 'dap_meta_nonce' );
	foreach ( dap_meta_fields()[ $post->post_type ] as $key => $label ) {
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="text" class="widefat" id="%1$s" name="%1$s" value="%3$s"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( get_post_meta( $post->ID, $key, true ) )
		);
	}
}

add_action(
	'save_post',
	static function ( $post_id, $post ) {
		$fields = dap_meta_fields()[ $post->post_type ] ?? null;
		if ( ! $fields
			|| ! isset( $_POST['dap_meta_nonce'] )
			|| ! wp_verify_nonce( sanitize_key( $_POST['dap_meta_nonce'] ), 'dap_meta' )
			|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			|| ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( array_keys( $fields ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) {
				update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
			}
		}
	},
	10,
	2
);
