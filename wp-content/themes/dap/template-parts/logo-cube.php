<?php
/**
 * Logo DAP – 3D kostka, která se po najetí myší (na dotyku po klepnutí)
 * překulí a rozloží do vodorovného pruhu D A P.
 * Animaci řídí assets/js/logo-cube.js, vzhled assets/css/main.css (.dap-logo).
 *
 * @package dap
 */

$dap_letters = array(
	'D' => 'M39.90 118.07V31.93Q39.90 31.03 40.41 30.51Q40.93 30.00 41.83 30.00H74.87Q85.29 30.00 93.32 33.60Q101.36 37.20 105.73 43.76Q110.10 50.31 110.10 58.93V91.07Q110.10 99.69 105.73 106.24Q101.36 112.80 93.32 116.40Q85.29 120.00 74.87 120.00H41.83Q40.93 120.00 40.41 119.49Q39.90 118.97 39.90 118.07ZM64.71 99.30H75.77Q80.14 99.30 82.97 95.89Q85.80 92.49 85.93 86.96V63.04Q85.93 57.51 83.10 54.11Q80.27 50.70 75.64 50.70H64.71Q64.07 50.70 64.07 51.34V98.66Q64.07 99.30 64.71 99.30Z',
	'A' => 'M92.11 118.33 89.28 108.30Q89.02 107.79 88.63 107.79H61.38Q60.99 107.79 60.73 108.30L57.91 118.33Q57.52 120.00 55.72 120.00H33.73Q31.42 120.00 32.06 117.81L59.19 31.54Q59.71 30.00 61.38 30.00H88.63Q90.31 30.00 90.82 31.54L117.95 117.81Q118.08 118.07 118.08 118.59Q118.08 120.00 116.28 120.00H94.29Q92.49 120.00 92.11 118.33ZM66.91 89.27H82.98Q83.75 89.27 83.49 88.50L75.26 59.70Q75.13 59.31 74.88 59.31Q74.62 59.31 74.49 59.70L66.39 88.50Q66.26 89.27 66.91 89.27Z',
	'P' => 'M112.10 59.57Q112.10 68.19 108.11 74.74Q104.13 81.30 96.93 84.90Q89.73 88.50 80.34 88.50H66.71Q66.07 88.50 66.07 89.14V118.07Q66.07 118.97 65.56 119.49Q65.04 120.00 64.14 120.00H43.83Q42.93 120.00 42.41 119.49Q41.90 118.97 41.90 118.07V31.93Q41.90 31.03 42.41 30.51Q42.93 30.00 43.83 30.00H81.50Q90.63 30.00 97.57 33.66Q104.51 37.33 108.31 44.08Q112.10 50.83 112.10 59.57ZM88.06 60.09Q88.06 55.84 85.16 53.27Q82.27 50.70 77.51 50.70H66.71Q66.07 50.70 66.07 51.34V68.57Q66.07 69.21 66.71 69.21H77.51Q82.27 69.21 85.16 66.71Q88.06 64.20 88.06 60.09Z',
);

/**
 * Jedna stěna kostky (150 × 150, písmeno je obrys z Barlow Black).
 */
$dap_face = static function ( $cls, $letter ) use ( $dap_letters ) {
	printf(
		'<span class="dap-logo__face %1$s"><svg viewBox="0 0 150 150" aria-hidden="true" focusable="false"><path d="%2$s"/></svg></span>',
		esc_attr( $cls ),
		esc_attr( $dap_letters[ $letter ] )
	);
};
?>
<a class="dap-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'DAP – Dlaždičské a asfaltérské práce, úvodní stránka', 'dap' ); ?>">
	<span class="dap-logo__stage" aria-hidden="true">
		<span class="dap-logo__cube">
			<?php
			$dap_face( 'is-front', 'A' );
			$dap_face( 'is-right', 'P' );
			$dap_face( 'is-left', 'D' );
			$dap_face( 'is-top', 'D' );
			$dap_face( 'is-bottom', 'D' );
			$dap_face( 'is-back', 'A' );
			?>
		</span>
	</span>
	<span class="dap-logo__text">
		<span class="dap-logo__name">DAP</span>
		<span class="dap-logo__claim"><?php esc_html_e( 'Dlaždičské a asfaltérské práce', 'dap' ); ?></span>
	</span>
</a>
