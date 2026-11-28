<?php
/**
 * Christmas lookbook catalog. Live prices/URLs come from WooCommerce SKUs when present.
 *
 * @package Leriez_Place_Live_Xmas_2026
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Child-theme asset URL.
 *
 * @param string $relative Path under the child /assets folder.
 * @return string
 */
function leriez_live_xmas_asset( $relative ) {
	return trailingslashit( get_stylesheet_directory_uri() ) . 'assets/' . ltrim( (string) $relative, '/' );
}

/**
 * Resolve a visible WooCommerce product by SKU.
 *
 * @param string $sku Product SKU.
 * @return WC_Product|null
 */
function leriez_live_xmas_product_by_sku( $sku ) {
	$sku = strtoupper( trim( (string) $sku ) );
	if ( '' === $sku || ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return null;
	}
	$id = (int) wc_get_product_id_by_sku( $sku );
	if ( $id < 1 ) {
		return null;
	}
	$product = wc_get_product( $id );
	if ( ! $product || ! $product->is_visible() ) {
		return null;
	}
	return $product;
}

/**
 * Plain-text display price.
 *
 * @param WC_Product $product Product.
 * @param string     $fallback Fallback string.
 * @return string
 */
function leriez_live_xmas_plain_price( $product, $fallback ) {
	if ( ! $product || ! function_exists( 'wc_price' ) ) {
		return $fallback;
	}
	$html = $product->get_price_html();
	$plain = trim( html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES, 'UTF-8' ) );
	return '' !== $plain ? $plain : $fallback;
}

/**
 * Lookbook slides for the homepage hero.
 *
 * @return array<int,array<string,string>>
 */
function leriez_live_xmas_lookbook_slides() {
	$hair = function_exists( 'leriez_place_hair_url' ) ? leriez_place_hair_url() : home_url( '/' );
	$ver  = defined( 'LERIEZ_LIVE_XMAS_2026_VERSION' ) ? LERIEZ_LIVE_XMAS_2026_VERSION : '1.2.0';

	$slides = array(
		array(
			'sku'          => 'LP-10099',
			'title'        => '24″ Bone-Straight HD Lace Unit',
			'spec'         => 'Look 01 · The Santa Reveal · Glossy bone-straight · HD lace',
			'price'        => '₦320,000.00',
			'pill'         => 'Bone-Straight Glow',
			'pill_label'   => 'Bone-straight glow: 24 inch HD lace',
			'alt'          => 'Santa in an aso-oke sash beside a woman in wine aso-oke and a glossy bone-straight wig',
			'pos'          => '72% 48%',
			'pos_mobile'   => 'center 36%',
		),
		array(
			'sku'          => '',
			'title'        => 'Holiday Glamour Wave Set',
			'spec'         => 'Look 02 · December Night Out · Burgundy waves, body wave & sleek closures',
			'price'        => '₦420,000.00',
			'pill'         => 'Burgundy Wave Rush',
			'pill_label'   => 'Burgundy wave rush: holiday glamour set',
			'alt'          => 'Three friends at a gold-lit vanity in burgundy waves, body waves, and sleek closures',
			'pos'          => '78% 52%',
			'pos_mobile'   => 'center 38%',
		),
		array(
			'sku'          => 'LP-10085',
			'title'        => '18″ Warm Blonde Donor Bouncy Frontal',
			'spec'         => 'Look 03 · The Studio Melt · 18″ donor bouncy · HD frontal',
			'price'        => '₦292,000.00',
			'pill'         => 'Blonde Lace Melt',
			'pill_label'   => 'Blonde lace melt: warm blonde frontal',
			'alt'          => 'Stylist perfecting an HD lace hairline on a client in a warm blonde donor bouncy frontal',
			'pos'          => '70% 48%',
			'pos_mobile'   => 'center 36%',
		),
		array(
			'sku'          => 'LP-10088',
			'title'        => 'Deep-Wave & Espresso Layered Gift Set',
			'spec'         => 'Look 04 · Unwrapping Luxury · Deep-wave curls & espresso layers · Gift-wrap ready',
			'price'        => '₦200,000.00',
			'pill'         => 'Unwrap the Curls',
			'pill_label'   => 'Unwrap the curls: deep-wave gift set',
			'alt'          => 'Two women unwrapping a velvet Leriez Place wig gift box',
			'pos'          => '58% 50%',
			'pos_mobile'   => 'center 40%',
		),
		array(
			'sku'          => 'LP-10087',
			'title'        => '10″ Bonestraight 5×5 HD Lace Closure',
			'spec'         => 'Look 05 · Holiday Lounge · 10″ bonestraight · 5×5 HD lace',
			'price'        => '₦100,000.00',
			'pill'         => 'Sleek Lounge',
			'pill_label'   => 'Sleek lounge: bonestraight closure',
			'alt'          => 'Woman seated full-length in a holiday lounge wearing a sleek bonestraight HD lace closure',
			'pos'          => '58% 55%',
			'pos_mobile'   => 'center 42%',
		),
		array(
			'sku'          => 'LP-10086',
			'title'        => 'Two-Toned Single Donor Bouncy 6×6',
			'spec'         => 'Look 06 · December Party · Two-toned bouncy · 6×6 HD lace',
			'price'        => '₦277,600.00',
			'pill'         => 'Two-Tone Party',
			'pill_label'   => 'Two-tone party: donor bouncy wig',
			'alt'          => 'Woman at a Christmas party wearing a two-toned honey and espresso donor bouncy wig',
			'pos'          => '52% 48%',
			'pos_mobile'   => 'center 36%',
		),
		array(
			'sku'          => '',
			'title'        => 'Gold Gele & Curly Donor Wig',
			'spec'         => 'Look 07 · Owambe Night · Curly unit · Aso-ebi & gele',
			'price'        => '₦185,000.00',
			'pill'         => 'Gele Glow',
			'pill_label'   => 'Gele glow: aso-ebi curly wig',
			'alt'          => 'Woman in a gold gele and burgundy aso-ebi with a curly wig at a Christmas owambe',
			'pos'          => '55% 42%',
			'pos_mobile'   => 'center 34%',
		),
		array(
			'sku'          => '',
			'title'        => 'Honey Body-Wave Lace Set',
			'spec'         => 'Look 08 · Agbada Evening · Honey body wave · Lace buba',
			'price'        => '₦240,000.00',
			'pill'         => 'Agbada Night',
			'pill_label'   => 'Agbada night: honey body-wave lace',
			'alt'          => 'Man in a cream agbada beside a woman in a lace buba, ankara wrapper, and honey body-wave wig',
			'pos'          => '50% 40%',
			'pos_mobile'   => 'center 32%',
		),
		array(
			'sku'          => '',
			'title'        => 'Ankara, Isiagu & Lace Wig Set',
			'spec'         => 'Look 09 · Family Unwrap · Pixie curls, burgundy waves & silver lace',
			'price'        => '₦360,000.00',
			'pill'         => 'Three Generations',
			'pill_label'   => 'Three generations: ankara isiagu and lace',
			'alt'          => 'Three women of different ages unwrapping a wig gift',
			'pos'          => '55% 48%',
			'pos_mobile'   => 'center 40%',
		),
	);

	foreach ( $slides as $i => &$slide ) {
		$n = $i + 1;
		$slide['src']        = leriez_live_xmas_asset( 'hero/hero-' . $n . '.jpg' ) . '?v=' . rawurlencode( $ver );
		$slide['src_mobile'] = leriez_live_xmas_asset( 'hero/hero-' . $n . '-mobile.jpg' ) . '?v=' . rawurlencode( $ver );
		$slide['view']       = $hair;
		$product             = leriez_live_xmas_product_by_sku( $slide['sku'] );
		if ( $product ) {
			$slide['title'] = $product->get_name();
			$slide['price'] = leriez_live_xmas_plain_price( $product, $slide['price'] );
			$slide['view']  = $product->get_permalink();
		}
		$wa_msg = sprintf(
			'Hi Leriez Place! I want to book this Christmas look: %1$s (%2$s).',
			$slide['title'],
			$slide['price']
		);
		$slide['wa'] = function_exists( 'leriez_place_whatsapp_url' )
			? leriez_place_whatsapp_url( $wa_msg )
			: 'https://wa.me/?text=' . rawurlencode( $wa_msg );
	}
	unset( $slide );

	return $slides;
}
