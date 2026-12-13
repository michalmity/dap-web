<?php
/**
 * Úvodní stránka (podle návrhu „Úvod – počítač“ / „Mobil“).
 *
 * @package dap
 */

get_header();

$dap_slides = dap_reference_slides();
$dap_foto   = DAP_URI . '/assets/img/foto/';
?>

<section class="hero" style="--hero-img: url('<?php echo esc_url( $dap_foto . 'praha-tramvaj.jpg' ); ?>')">
	<img class="hero__img" src="<?php echo esc_url( $dap_foto . 'praha-tramvaj.jpg' ); ?>" alt="<?php esc_attr_e( 'Pražská ulice s tramvajovou tratí v dlažbě', 'dap' ); ?>" fetchpriority="high">
	<div class="wrap hero__inner">
		<div class="hero__panel">
			<p class="eyebrow"><?php esc_html_e( 'Na pražských ulicích od roku 1992', 'dap' ); ?></p>
			<h1 class="hero__title"><?php esc_html_e( 'Dlažby a asfalty pro pražské ulice', 'dap' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'Stavíme pěší zóny, obnovujeme mozaikové chodníky a opravujeme asfaltové povrchy. Pro Technickou správu komunikací, městské části i soukromé investory.', 'dap' ); ?></p>
			<div class="btn-row">
				<a class="btn btn--navy" href="<?php echo esc_url( home_url( '/sluzby/' ) ); ?>"><?php esc_html_e( 'Naše služby', 'dap' ); ?><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></a>
				<a class="btn btn--outline" href="#reference"><?php esc_html_e( 'Reference', 'dap' ); ?></a>
			</div>
		</div>
	</div>
	<a class="hero__scroll" href="#reference"><?php esc_html_e( 'Reference', 'dap' ); ?><span aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg></span></a>
</section>

<section id="reference" class="refs" aria-roledescription="<?php esc_attr_e( 'posuvník', 'dap' ); ?>" aria-label="<?php esc_attr_e( 'Reference', 'dap' ); ?>">
	<div class="wrap section-head">
		<h2 class="h2"><?php esc_html_e( 'Reference', 'dap' ); ?></h2>
		<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'reference' ) ); ?>"><?php esc_html_e( 'Všechny reference', 'dap' ); ?><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></a>
	</div>

	<div class="wrap">
	<div class="refs__viewport" data-slider>
		<ul class="refs__track" data-slider-track>
			<?php foreach ( $dap_slides as $i => $s ) : ?>
				<li class="refs__slide">
					<a class="ref-card ref-card--<?php echo esc_attr( $s['tone'] ); ?>" href="<?php echo esc_url( $s['url'] ); ?>"
						data-ref-index="<?php echo (int) $i; ?>"
						draggable="false">
						<?php if ( $s['img'] ) : ?>
							<img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" loading="<?php echo $i < 2 ? 'eager' : 'lazy'; ?>" draggable="false">
						<?php endif; ?>
						<span class="ref-card__plus" aria-hidden="true"><?php echo dap_icon( 'plus', 16 ); // phpcs:ignore ?></span>
						<span class="ref-card__overlay">
							<span class="ref-card__cat"><?php echo esc_html( $s['kategorie'] ); ?></span>
							<span class="ref-card__title"><?php echo esc_html( $s['nazev'] ); ?></span>
							<span class="ref-card__more"><?php esc_html_e( 'Zobrazit detail', 'dap' ); ?><?php echo dap_icon( 'arrow-right', 16 ); // phpcs:ignore ?></span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	</div>

	<div class="wrap refs__controls">
		<div class="refs__bars" data-slider-bars></div>
		<div class="refs__nav">
			<span class="refs__hint"><?php echo dap_icon( 'swipe' ); // phpcs:ignore ?><?php esc_html_e( 'Posuňte nebo klikněte na fotku', 'dap' ); ?></span>
			<button type="button" class="round-btn" data-slider-prev aria-label="<?php esc_attr_e( 'Předchozí fotka', 'dap' ); ?>"><?php echo dap_icon( 'arrow-left' ); // phpcs:ignore ?></button>
			<button type="button" class="round-btn" data-slider-next aria-label="<?php esc_attr_e( 'Další fotka', 'dap' ); ?>"><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></button>
		</div>
	</div>

	<?php // Data pro detail v okně (bez JS vede karta na stránku reference). ?>
	<script type="application/json" id="dap-refs-data"><?php echo wp_json_encode( array_values( $dap_slides ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?></script>

	<dialog class="ref-dialog" aria-labelledby="ref-dialog-title">
		<div class="ref-dialog__box">
			<img class="ref-dialog__img" src="" alt="">
			<div class="ref-dialog__body">
				<span class="eyebrow ref-dialog__cat"></span>
				<h3 id="ref-dialog-title" class="ref-dialog__title"></h3>
				<p class="icon-line ref-dialog__place"><?php echo dap_icon( 'pin' ); // phpcs:ignore ?><span></span></p>
				<p class="ref-dialog__text"></p>
				<a class="link-arrow ref-dialog__link" href="#"><?php esc_html_e( 'Celá reference', 'dap' ); ?><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			</div>
			<button type="button" class="ref-dialog__close" aria-label="<?php esc_attr_e( 'Zavřít detail', 'dap' ); ?>"><?php echo dap_icon( 'close', 20 ); // phpcs:ignore ?></button>
		</div>
	</dialog>
</section>

<section id="onas" class="about">
	<div class="wrap about__inner">
		<img class="about__img" src="<?php echo esc_url( $dap_foto . 'oprava-trati.jpg' ); ?>" alt="<?php esc_attr_e( 'Parta při opravě povrchu u tramvajové trati', 'dap' ); ?>" loading="lazy">
		<div class="about__text">
			<h2 class="h2"><?php esc_html_e( 'Pražská firma, která zná každou kostku', 'dap' ); ?></h2>
			<p><?php esc_html_e( 'DAP pracuje v Praze od roku 1992. Pro Technickou správu komunikací vedeme sdružení v rámcové dohodě na údržbu pražských komunikací.', 'dap' ); ?></p>
			<p><?php esc_html_e( 'Máme vlastní dlaždiče a asfaltéry, takže stavbu zvládneme od přípravy po předání.', 'dap' ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( home_url( '/o-nas/' ) ); ?>"><?php esc_html_e( 'Certifikáty a údaje o firmě', 'dap' ); ?><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<section id="kariera" class="career">
	<div class="wrap career__inner">
		<div class="career__text">
			<h2 class="career__title"><?php esc_html_e( 'Hledáme dlaždiče a asfaltéry', 'dap' ); ?></h2>
			<p><?php esc_html_e( 'Stálá práce v Praze, vlastní parta a pět týdnů dovolené.', 'dap' ); ?></p>
		</div>
		<a class="btn btn--red btn--lg" href="<?php echo esc_url( get_post_type_archive_link( 'volne_misto' ) ); ?>"><?php esc_html_e( 'Volná místa', 'dap' ); ?><?php echo dap_icon( 'arrow-right' ); // phpcs:ignore ?></a>
	</div>
</section>

<?php
get_footer();
