<?php
/**
 * Pomocné funkce: ikony, údaje o firmě, reference pro posuvník.
 *
 * @package dap
 */

defined( 'ABSPATH' ) || exit;

/**
 * Údaje o firmě (patička, kontakty). Později případně do Nastavení → Obecné.
 *
 * @return array<string, string>
 */
function dap_company() {
	return array(
		'nazev'    => 'DAP a.s.',
		'ulice'    => 'Sarajevská 1498/17',
		'mesto'    => '120 00 Praha 2',
		'telefon'  => '+420222560202',
		'tel_text' => '222 560 202',
		'email'    => 'dap@dap.cz',
		'ico'      => '26508583',
		'heslo'    => 'Vesele si šlapu, po chodníku z Dapu.',
	);
}

/**
 * Tenké liniové ikony 24 × 24 (stroke = currentColor).
 *
 * @param string $name Název ikony.
 * @param int    $size Velikost v px.
 */
function dap_icon( $name, $size = 18 ) {
	$paths = array(
		'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-left'  => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'swipe'       => '<path d="M7 8l-4 4 4 4M17 8l4 4-4 4M3 12h18"/>',
		'plus'        => '<path d="M12 5v14M5 12h14"/>',
		'close'       => '<path d="M6 6l12 12M18 6 6 18"/>',
		'pin'         => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'phone'       => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'        => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
	);
	if ( empty( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="dap-icon" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		(int) $size,
		$paths[ $name ] // Pevné SVG z tohoto souboru.
	);
}

/**
 * Reference pro posuvník na úvodní stránce.
 * Dokud v administraci žádné nejsou, vrátí ukázkové s fotkami ze šablony.
 *
 * @param int $limit Počet.
 * @return array<int, array<string, string>>
 */
function dap_reference_slides( $limit = 8 ) {
	$out   = array();
	$query = new WP_Query(
		array(
			'post_type'      => 'reference',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);

	foreach ( $query->posts as $i => $p ) {
		$terms = get_the_terms( $p, 'druh_prace' );
		$out[] = array(
			'nazev'     => get_the_title( $p ),
			'kategorie' => $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '',
			'misto'     => trim( implode( ' · ', array_filter( array( get_post_meta( $p->ID, 'dap_misto', true ), get_post_meta( $p->ID, 'dap_rok', true ) ) ) ) ),
			'popis'     => get_the_excerpt( $p ),
			'img'       => get_the_post_thumbnail_url( $p, 'dap-karta' ) ? get_the_post_thumbnail_url( $p, 'dap-karta' ) : '',
			'alt'       => get_post_meta( get_post_thumbnail_id( $p ), '_wp_attachment_image_alt', true ),
			'url'       => get_permalink( $p ),
			'tone'      => 0 === $i % 2 ? 'blue' : 'red',
		);
	}

	if ( $out ) {
		return $out;
	}

	// Ukázková data (zástupné texty – nahradit skutečnými referencemi).
	$demo = array(
		array( 'praha-tramvaj', 'Dlažba', 'Tramvajová trať v dlažbě', 'Pražská ulice s tramvajovou tratí v dlažbě' ),
		array( 'zulova-kostka', 'Dlažba', 'Ulice z žulové kostky', 'Ulice z žulové kostky' ),
		array( 'asfalt-prechod', 'Asfalt', 'Nový povrch a přechod', 'Nový asfalt a přechod s varovným pásem' ),
		array( 'oprava-trati', 'Údržba', 'Oprava u tramvajové trati', 'Oprava povrchu u tramvajové trati' ),
	);
	foreach ( $demo as $i => $d ) {
		$out[] = array(
			'nazev'     => $d[2],
			'kategorie' => $d[1],
			'misto'     => '[Ulice], Praha [X] · [Rok]',
			'popis'     => '[Krátký popis stavby: co jsme dělali, rozsah v m², termín a pro koho.]',
			'img'       => DAP_URI . '/assets/img/foto/' . $d[0] . '.jpg',
			'alt'       => $d[3],
			'url'       => get_post_type_archive_link( 'reference' ),
			'tone'      => 0 === $i % 2 ? 'blue' : 'red',
		);
	}
	return $out;
}

/**
 * Odkaz na stránku podle jejího slugu. Když stránka neexistuje, vrátí záložní odkaz,
 * aby na webu nebyly mrtvé odkazy.
 *
 * @param string $slug     Slug stránky.
 * @param string $fallback Záložní odkaz (relativní k úvodu), např. '#kontakt'.
 */
function dap_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return $fallback ? home_url( '/' . $fallback ) : home_url( '/' );
}

/**
 * Záložní menu, dokud v administraci není nastavené žádné.
 */
function dap_fallback_menu() {
	$items = array(
		__( 'Služby', 'dap' )    => dap_page_url( 'sluzby' ),
		__( 'Reference', 'dap' ) => get_post_type_archive_link( 'reference' ),
		__( 'O nás', 'dap' )     => dap_page_url( 'o-nas', '#onas' ),
		__( 'Kariéra', 'dap' )   => get_post_type_archive_link( 'volne_misto' ),
	);
	echo '<ul class="dap-menu">';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
