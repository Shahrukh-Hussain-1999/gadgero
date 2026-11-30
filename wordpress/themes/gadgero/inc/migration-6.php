<?php
/**
 * Migration v6 — client review 30.11.2026 (points 3, 5, 6). Batched like v3; returns true when finished.
 *
 * Step 0: German colour names (slugs unchanged), product codes, specs, German short + long descriptions,
 *         category descriptions, site tagline matching the real range.
 * Step 1..n: rebuild the products whose storage options were wrong (one per request):
 *         - Galaxy S24+, S25+, S26, S26+: "128 GB" does not exist for these models (Samsung DE / Newsroom) → 256 GB.
 *         - Galaxy S25 Ultra, S26 Ultra: had no storage → official options 256 GB / 512 GB / 1 TB.
 *         - iPad "10,9 Zoll (11. Generation)" → Apple's name "iPad 11 Zoll (A16, 2025)".
 *         Product photos already imported are set again on the new variations.
 *
 * @package Gadgero
 */

defined( 'ABSPATH' ) || exit;

/** Codes rebuilt in v6. */
function gadgero_v6_rebuild_codes() {
	return array( 'S24P' => 'Galaxy S24+', 'S25P' => 'Galaxy S25+', 'S26' => 'Galaxy S26', 'S26P' => 'Galaxy S26+', 'S25U' => 'Galaxy S25 Ultra', 'S26U' => 'Galaxy S26 Ultra', 'IPAD11' => 'iPad 10,9 Zoll (11. Generation, 2025)' );
}

/** German colour names (slug => name). Samsung's own colour names stay as Samsung uses them in Germany. */
function gadgero_v6_colour_names() {
	return array(
		'black'         => 'Schwarz',
		'white'         => 'Weiß',
		'blue'          => 'Blau',
		'silver'        => 'Silber',
		'yellow'        => 'Gelb',
		'green'         => 'Grün',
		'purple'        => 'Violett',
		'gray'          => 'Grau',
		'graphite'      => 'Graphit',
		'midnight'      => 'Mitternacht',
		'starlight'     => 'Polarstern',
		'ultramarine'   => 'Ultramarin',
		'teal'          => 'Blaugrün',
		'mist-blue'     => 'Nebelblau',
		'sage'          => 'Salbei',
		'lavender'      => 'Lavendel',
		'soft-pink'     => 'Hellrosa',
		'titan-black'   => 'Titan Schwarz',
		'titan-white'   => 'Titan Weiß',
		'titan-natural' => 'Titan Natur',
		'titan-desert'  => 'Titan Wüstensand',
		'deep-blue'     => 'Tiefblau',
		'space-gray'    => 'Space Grau',
	);
}

/** Catalogue entry by code. */
function gadgero_catalogue_entry( $code ) {
	foreach ( gadgero_catalogue_v3() as $d ) {
		if ( $d['code'] === $code ) {
			return $d;
		}
	}
	return null;
}

/** German long description from the highlight line. */
function gadgero_v6_description( array $d, $hl ) {
	$what = 'tablets' === $d['cat'] ? 'Tablet' : 'Smartphone';
	return '<p>Das ' . esc_html( $d['brand'] . ' ' . $d['n'] ) . ' erhalten Sie bei Gadgero als Neugerät. ' . esc_html( $hl ) . '</p>'
		. '<p>Wählen Sie oben die gewünschte ' . ( isset( $d['sz'] ) ? 'Bildschirmgröße, ' : '' ) . ( count( $d['st'] ) > 1 ? 'Speichergröße und ' : '' ) . 'Farbe – Abbildung, Artikelnummer und Verfügbarkeit passen sich Ihrer Auswahl an, und genau diese Konfiguration erscheint im Warenkorb, in der Kasse und in der Bestellbestätigung.</p>'
		. '<p>Alle technischen Daten des ' . esc_html( $what ) . 's und den Lieferumfang finden Sie in der Tabelle „Technische Daten“. Fragen zu Verfügbarkeit oder Preis beantworten wir gern persönlich.</p>';
}

/** Specs, code, descriptions for one product. */
function gadgero_v6_apply_content( $pid, array $d ) {
	$p = wc_get_product( $pid );
	if ( ! $p ) {
		return;
	}
	$lib = gadgero_spec_library_v6();
	$hl  = gadgero_spec_highlights_old()[ $d['code'] ] ?? '';
	if ( isset( $lib[ $d['code'] ] ) ) {
		$p->update_meta_data( '_gadgero_specs', implode( "\n", $lib[ $d['code'] ]['rows'] ) );
		$p->update_meta_data( '_gadgero_spec_source', $lib[ $d['code'] ]['src'] );
		$hl = $lib[ $d['code'] ]['hl'];
	}
	$p->update_meta_data( '_gadgero_code', $d['code'] );
	if ( $hl ) {
		$p->set_short_description( $hl );
		$p->set_description( gadgero_v6_description( $d, $hl ) );
	}
	$p->save();
}

/** Set already-imported photos (assets/product-images/<CODE>--<colour>.webp) on a product's variations. */
function gadgero_v6_apply_images( $pid, $code ) {
	$p = wc_get_product( $pid );
	if ( ! $p ) {
		return;
	}
	foreach ( (array) get_option( 'gadgero_img_done', array() ) as $key => $aid ) {
		$file = strstr( $key, '@', true );
		if ( ! $aid || 0 !== strpos( $file, $code . '--' ) || ! get_post( $aid ) ) {
			continue;
		}
		$colour = substr( pathinfo( $file, PATHINFO_FILENAME ), strlen( $code ) + 2 );
		foreach ( $p->get_children() as $vid ) {
			$v = wc_get_product( $vid );
			if ( $v && ( 'all' === $colour || $colour === ( $v->get_attributes()['pa_colour'] ?? '' ) ) ) {
				$v->set_image_id( $aid );
				$v->save();
			}
		}
		wp_update_post( array( 'ID' => $aid, 'post_parent' => $pid ) );
	}
	gadgero_set_main_image( $p );
}

function gadgero_migration_6() {
	$state = (array) get_option( 'gadgero_mig6_state', array( 'step' => 0 ) );
	$step  = (int) $state['step'];
	$codes = array_keys( gadgero_v6_rebuild_codes() );

	if ( 0 === $step ) {
		// 1. German colour names. Unused leftovers from the first demo catalogue are removed so names stay unique.
		foreach ( array( 'space-grey', 'space-black', 'natural-titanium' ) as $old ) {
			$t = get_term_by( 'slug', $old, 'pa_colour' );
			if ( $t && 0 === (int) $t->count ) {
				wp_delete_term( $t->term_id, 'pa_colour' );
			}
		}
		foreach ( gadgero_v6_colour_names() as $slug => $name ) {
			$t = get_term_by( 'slug', $slug, 'pa_colour' );
			if ( $t && $t->name !== $name ) {
				wp_update_term( $t->term_id, 'pa_colour', array( 'name' => $name ) );
			}
		}
		// 2. German, descriptive URLs: /produkt/<name>/ and /kategorie/smartphones/ (staging is not indexed yet).
		$t = get_term_by( 'slug', 'phones', 'product_cat' );
		if ( $t ) {
			wp_update_term( $t->term_id, 'product_cat', array( 'slug' => 'smartphones' ) );
		}
		$perma                  = (array) get_option( 'woocommerce_permalinks', array() );
		$perma['product_base']  = 'produkt';
		$perma['category_base'] = 'kategorie';
		$perma['tag_base']      = 'schlagwort';
		update_option( 'woocommerce_permalinks', $perma );
		update_option( 'gadgero_flush_rewrite', 1 );
		$GLOBALS['gadgero_flush_later'] = true; // flush on the next request, after WooCommerce registered the new bases
		// Image alt texts with the German colour names.
		foreach ( (array) get_option( 'gadgero_img_done', array() ) as $key => $aid ) {
			$file = strstr( $key, '@', true );
			if ( ! $aid || ! get_post( $aid ) ) {
				continue;
			}
			[ $code, $colour ] = explode( '--', pathinfo( $file, PATHINFO_FILENAME ), 2 );
			$pid  = gadgero_product_by_code( $code );
			$term = 'all' === $colour ? null : get_term_by( 'slug', $colour, 'pa_colour' );
			if ( $pid ) {
				$title = get_the_title( $pid );
				$brand = gadgero_brand( wc_get_product( $pid ) );
				$full  = 0 === strpos( $title, $brand ) ? $title : trim( $brand . ' ' . $title );
				update_post_meta( $aid, '_wp_attachment_image_alt', $full . ( $term ? ' in ' . $term->name : '' ) );
			}
		}
		// 3. Specs + descriptions for every catalogue product that is not rebuilt.
		foreach ( gadgero_catalogue_v3() as $d ) {
			if ( in_array( $d['code'], $codes, true ) ) {
				continue;
			}
			$pid = gadgero_mig_product_any( $d['n'] );
			if ( $pid ) {
				gadgero_v6_apply_content( $pid, $d );
			}
		}
		// 4. Range shown to visitors = range on sale: new smartphones and tablets from Apple and Samsung.
		update_option( 'blogdescription', 'Neue Smartphones und Tablets von Apple und Samsung' );
		$cat_desc = array(
			'smartphones'  => 'Neue Smartphones von Apple und Samsung: iPhone 14 bis iPhone 17 Pro Max sowie die Galaxy S24-, S25- und S26-Serie inklusive FE- und Ultra-Modellen. Jede Konfiguration mit eigener Artikelnummer, vollständigen technischen Daten und Lieferumfang.',
			'tablets' => 'Neue iPads von Apple: iPad (10. Generation), iPad (A16) sowie iPad Air mit M3- und M4-Chip in 11 und 13 Zoll – mit vollständigen technischen Daten und Lieferumfang.',
		);
		foreach ( $cat_desc as $slug => $desc ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $t ) {
				wp_update_term( $t->term_id, 'product_cat', array( 'description' => $desc ) );
			}
		}
		update_option( 'gadgero_mig6_state', array( 'step' => 1 ), false );
		return false;
	}

	if ( $step <= count( $codes ) ) {
		$code     = $codes[ $step - 1 ];
		$old_name = gadgero_v6_rebuild_codes()[ $code ];
		$d        = gadgero_catalogue_entry( $code );
		try {
			$old      = gadgero_mig_product_any( $old_name );
			$order    = 10 + $step;
			$featured = false;
			// Remove every copy under the old or the new name (re-run safe, never leaves duplicates).
			foreach ( array_unique( array( $old_name, $d['n'] ) ) as $nm ) {
				while ( ( $id = gadgero_mig_product_any( $nm ) ) && ( $op = wc_get_product( $id ) ) ) {
					$order    = $op->get_menu_order();
					$featured = $featured || $op->is_featured();
					foreach ( $op->get_children() as $c ) {
						wp_delete_post( $c, true );
					}
					$op->delete( true );
				}
			}
			gadgero_mig_create( $d, $order );
			$pid = gadgero_mig_product_any( $d['n'] );
			if ( $pid ) {
				$np = wc_get_product( $pid );
				$np->set_featured( $featured || in_array( $d['n'], gadgero_featured_v3(), true ) );
				$np->save();
				gadgero_v6_apply_content( $pid, $d );
				gadgero_v6_apply_images( $pid, $code );
				if ( (int) get_theme_mod( 'gadgero_campaign_product' ) === (int) $old ) {
					set_theme_mod( 'gadgero_campaign_product', $pid );
				}
			}
		} catch ( Throwable $e ) {
			error_log( 'Gadgero v6: ' . $code . ' failed: ' . $e->getMessage() ); // phpcs:ignore
			$failed   = (array) get_option( 'gadgero_mig6_failed', array() );
			$failed[] = $code . ': ' . $e->getMessage();
			update_option( 'gadgero_mig6_failed', $failed, false );
		}
		update_option( 'gadgero_mig6_state', array( 'step' => $step + 1 ), false );
		return false;
	}

	// Finish.
	$pending   = (array) get_option( 'gadgero_pending_confirmations', array() );
	$pending[] = 'Storage options (review 30.11.2026): Galaxy S24+/S25+/S26/S26+ now 256 GB only (128 GB does not exist for these models); Galaxy S25 Ultra/S26 Ultra now 256 GB / 512 GB / 1 TB – please confirm which capacities you will stock.';
	$pending[] = 'Box contents marked (*) follow the manufacturer standard box – please check against the delivered stock.';
	update_option( 'gadgero_pending_confirmations', array_values( array_unique( $pending ) ) );
	delete_option( 'gadgero_mig6_state' );
	wc_delete_product_transients();
	return true;
}

/** Migration v7: readable URLs for the "+" models ("galaxy-s24-2" → "galaxy-s24-plus"). */
function gadgero_migration_7() {
	foreach ( array( 'S24P' => 'galaxy-s24-plus', 'S25P' => 'galaxy-s25-plus', 'S26P' => 'galaxy-s26-plus' ) as $code => $slug ) {
		$pid = gadgero_product_by_code( $code );
		if ( $pid && get_post_field( 'post_name', $pid ) !== $slug ) {
			wp_update_post( array( 'ID' => $pid, 'post_name' => $slug ) ); // WordPress keeps a redirect from the old slug
		}
	}
}
