<?php
/**
 * SEO foundation (client review 30.11.2026, point 7) — no plugin needed:
 * unique German titles + meta descriptions, robots rules for filter / sort / cart URLs, canonicals for archives,
 * Product(Group) / Offer, WebSite and Organization structured data (BreadcrumbList comes from WooCommerce),
 * Open Graph, a clean XML sitemap (/wp-sitemap.xml), Search Console verification tag.
 *
 * Staging stays "noindex, nofollow": WordPress adds it while Settings → Reading → "Discourage search engines" is on.
 * This file only ever adds noindex, it never removes it. Production steps: docs/SEO.md.
 *
 * @package Gadgero
 */

defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------ */
/* Rewrite flush after the permalink bases changed (migration v6)        */
/* ------------------------------------------------------------------ */
add_action(
	'init',
	function () {
		if ( get_option( 'gadgero_flush_rewrite' ) && empty( $GLOBALS['gadgero_flush_later'] ) ) {
			flush_rewrite_rules( false );
			delete_option( 'gadgero_flush_rewrite' );
		}
	},
	999
);

/* ------------------------------------------------------------------ */
/* Helpers                                                               */
/* ------------------------------------------------------------------ */

/** "Samsung Galaxy S25 Ultra" / "Apple iPhone Duo" (brand once). */
function gadgero_full_name( WC_Product $p ) {
	$name  = $p->get_name();
	$brand = gadgero_brand( $p );
	return ( $brand && 0 !== strpos( $name, $brand ) ) ? $brand . ' ' . $name : $name;
}

/** Shorten to ~$max characters at a word boundary. */
function gadgero_seo_trim( $text, $max = 155 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max - 1 );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );
	return rtrim( $cut, ' ,;:–-' ) . '…';
}

/** Category SEO texts (slug => [title, description]). */
function gadgero_seo_terms() {
	return array(
		'smartphones' => array( 'Smartphones von Apple & Samsung neu kaufen', 'Neue Smartphones kaufen: iPhone 14 bis 17 Pro Max und Samsung Galaxy S24, S25 und S26 inkl. FE und Ultra – mit allen technischen Daten.' ),
		'tablets'     => array( 'iPad & iPad Air neu kaufen – Apple Tablets', 'Neue Apple Tablets kaufen: iPad (10. Generation), iPad (A16) und iPad Air mit M3 oder M4 in 11 und 13 Zoll – mit allen technischen Daten und Lieferumfang.' ),
	);
}

/** True for URLs that only re-sort / filter a listing or are part of the order process. */
function gadgero_seo_is_utility_url() {
	foreach ( array_keys( $_GET ) as $k ) { // phpcs:ignore WordPress.Security.NonceVerification
		if ( in_array( $k, array( 'orderby', 'add-to-cart', 'min_price', 'max_price', 'rating_filter', 'per_page' ), true ) || 0 === strpos( $k, 'filter_' ) || 0 === strpos( $k, 'query_type_' ) || 0 === strpos( $k, 'attribute_' ) ) {
			return true;
		}
	}
	return is_search() || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) );
}

/* ------------------------------------------------------------------ */
/* Titles                                                                */
/* ------------------------------------------------------------------ */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$site = get_bloginfo( 'name' );
		if ( is_front_page() ) {
			return $site . ' – Neue iPhones, Galaxy-Smartphones & iPads kaufen';
		}
		if ( function_exists( 'is_product' ) && is_product() ) {
			$p = wc_get_product( get_queried_object_id() );
			return $p ? gadgero_full_name( $p ) . ' neu kaufen | ' . $site : $title;
		}
		if ( function_exists( 'is_shop' ) && is_shop() ) {
			return 'Alle Geräte: iPhone, Samsung Galaxy & iPad neu kaufen | ' . $site;
		}
		if ( is_tax( 'product_cat' ) ) {
			$t = get_queried_object();
			$m = gadgero_seo_terms()[ $t->slug ] ?? null;
			return ( $m ? $m[0] : $t->name . ' neu kaufen' ) . ' | ' . $site;
		}
		if ( is_tax( 'product_brand' ) ) {
			return get_queried_object()->name . ' Smartphones & Tablets neu kaufen | ' . $site;
		}
		return $title;
	}
);

/* ------------------------------------------------------------------ */
/* Meta description                                                      */
/* ------------------------------------------------------------------ */
function gadgero_meta_description() {
	if ( is_front_page() ) {
		return 'Neue Smartphones und Tablets von Apple und Samsung: iPhone 14 bis iPhone 17 Pro Max, Galaxy S24, S25 und S26 sowie iPad und iPad Air – mit vollständigen technischen Daten.';
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		$p = wc_get_product( get_queried_object_id() );
		return $p ? gadgero_seo_trim( gadgero_full_name( $p ) . ' neu kaufen bei Gadgero. ' . $p->get_short_description() ) : '';
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return 'Alle neuen Smartphones und Tablets bei Gadgero: Apple iPhone, Samsung Galaxy S und iPad – jedes Modell mit Speicher, Farbe, technischen Daten und Lieferumfang.';
	}
	if ( is_tax( array( 'product_cat', 'product_brand' ) ) ) {
		$t = get_queried_object();
		$m = gadgero_seo_terms()[ $t->slug ] ?? null;
		return gadgero_seo_trim( $m ? $m[1] : ( $t->description ? $t->description : $t->name . ' neu kaufen bei Gadgero.' ) );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		return gadgero_seo_trim( has_excerpt( $post ) ? get_the_excerpt( $post ) : strip_shortcodes( $post->post_content ) );
	}
	return '';
}

add_action(
	'wp_head',
	function () {
		$desc = gadgero_meta_description();
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . "\">\n";
		}
		// Archive canonicals (singular pages get WordPress' own rel=canonical, which ignores ?attribute_… variation URLs).
		if ( ( function_exists( 'is_shop' ) && is_shop() ) || is_tax( array( 'product_cat', 'product_brand' ) ) ) {
			$url   = is_shop() ? wc_get_page_permalink( 'shop' ) : get_term_link( get_queried_object() );
			$paged = (int) get_query_var( 'paged' );
			if ( $paged > 1 && ! is_wp_error( $url ) ) {
				$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' );
			}
			if ( ! is_wp_error( $url ) ) {
				echo '<link rel="canonical" href="' . esc_url( $url ) . "\">\n";
			}
		}
		// Search Console (client's own property, see docs/SEO.md).
		$gsc = trim( (string) get_theme_mod( 'gadgero_gsc_verification', '' ) );
		if ( $gsc ) {
			echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . "\">\n";
		}
		gadgero_open_graph( $desc );
	},
	2
);

/* ------------------------------------------------------------------ */
/* Robots                                                                */
/* ------------------------------------------------------------------ */
add_filter(
	'wp_robots',
	function ( array $robots ) {
		$empty_term = is_tax() && 0 === (int) get_queried_object()->count;
		if ( gadgero_seo_is_utility_url() || $empty_term || is_404() || is_attachment() || is_author() || is_date() ) {
			$robots['noindex'] = true;
			$robots['follow']  = empty( $robots['nofollow'] );
			unset( $robots['max-image-preview'] );
		} elseif ( empty( $robots['noindex'] ) ) {
			$robots['max-image-preview'] = 'large';
		}
		return $robots;
	}
);

/* ------------------------------------------------------------------ */
/* Open Graph                                                            */
/* ------------------------------------------------------------------ */
function gadgero_open_graph( $desc ) {
	$type  = 'website';
	$img   = '';
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
	if ( function_exists( 'is_product' ) && is_product() ) {
		$p    = wc_get_product( get_queried_object_id() );
		$type = 'product';
		$img  = $p && $p->get_image_id() ? wp_get_attachment_image_url( $p->get_image_id(), 'large' ) : '';
	}
	echo '<meta property="og:locale" content="de_DE">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . "\">\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . "\">\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . "\">\n";
	}
	if ( $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . "\">\n";
	}
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . "\">\n";
	}
}

/* ------------------------------------------------------------------ */
/* Structured data                                                       */
/* ------------------------------------------------------------------ */
add_action(
	'wp_footer',
	function () {
		$data = array();
		if ( is_front_page() ) {
			$data[] = array(
				'@context' => 'https://schema.org',
				'@type'    => 'WebSite',
				'name'     => get_bloginfo( 'name' ),
				'url'      => home_url( '/' ),
				'inLanguage' => 'de-DE',
			);
			$data[] = array_filter(
				array(
					'@context' => 'https://schema.org',
					'@type'    => 'Organization',
					'name'     => get_bloginfo( 'name' ),
					'url'      => home_url( '/' ),
					'logo'     => gadgero_logo_url(),
					'email'    => get_theme_mod( 'gadgero_email', '' ),
				)
			);
		}
		if ( function_exists( 'is_product' ) && is_product() ) {
			$p = wc_get_product( get_queried_object_id() );
			if ( $p ) {
				$data[] = gadgero_product_schema( $p );
			}
		}
		foreach ( $data as $d ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $d, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}
	},
	5
);

/** Offer for a variation / simple product — only when a real price exists (no price → no Offer, never 0 €). */
function gadgero_offer_schema( WC_Product $p, $url ) {
	if ( ! gadgero_has_price( $p ) ) {
		return null;
	}
	return array(
		'@type'         => 'Offer',
		'url'           => $url,
		'price'         => wc_format_decimal( $p->get_price(), wc_get_price_decimals() ),
		'priceCurrency' => get_woocommerce_currency(),
		'availability'  => 'https://schema.org/' . ( $p->is_in_stock() ? 'InStock' : 'OutOfStock' ),
		'itemCondition' => 'https://schema.org/' . ( 'refurbished' === gadgero_condition( $p ) ? 'RefurbishedCondition' : 'NewCondition' ),
		'seller'        => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
	);
}

/** ProductGroup with one Product per variation (Google's variant markup), or a single Product. */
function gadgero_product_schema( WC_Product $p ) {
	$brand = gadgero_brand( $p );
	$cats  = wc_get_product_terms( $p->get_id(), 'product_cat', array( 'fields' => 'names' ) );
	$base  = array_filter(
		array(
			'@context'    => 'https://schema.org',
			'name'        => gadgero_full_name( $p ),
			'description' => gadgero_seo_trim( $p->get_short_description() ? $p->get_short_description() : $p->get_description(), 300 ),
			'url'         => get_permalink( $p->get_id() ),
			'image'       => $p->get_image_id() ? wp_get_attachment_image_url( $p->get_image_id(), 'large' ) : null,
			'brand'       => $brand ? array( '@type' => 'Brand', 'name' => $brand ) : null,
			'category'    => $cats ? $cats[0] : null,
		)
	);
	if ( ! $p->is_type( 'variable' ) ) {
		$base['@type'] = 'Product';
		$base['sku']   = $p->get_sku();
		$offer         = gadgero_offer_schema( $p, $base['url'] );
		if ( $offer ) {
			$base['offers'] = $offer;
		}
		return array_filter( $base );
	}
	$base['@type']          = 'ProductGroup';
	$base['productGroupID'] = get_post_meta( $p->get_id(), '_gadgero_code', true ) ? get_post_meta( $p->get_id(), '_gadgero_code', true ) : (string) $p->get_id();
	$varies                 = array();
	$variants               = array();
	foreach ( $p->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		if ( ! $v || 'publish' !== $v->get_status() ) {
			continue;
		}
		$attrs = $v->get_attributes();
		$url   = add_query_arg( array_map( 'rawurlencode', array_combine( array_map( fn( $k ) => 'attribute_' . $k, array_keys( $attrs ) ), array_values( $attrs ) ) ), $base['url'] );
		$item  = array(
			'@type' => 'Product',
			'name'  => gadgero_full_name( $p ) . ' ' . gadgero_config_line( $v, array(), false ),
			'sku'   => $v->get_sku(),
			'url'   => $url,
			'image' => $v->get_image_id( 'edit' ) ? wp_get_attachment_image_url( $v->get_image_id( 'edit' ), 'large' ) : null, // own photo only, never another colour's
		);
		$props = array();
		foreach ( $attrs as $tax => $slug ) {
			$term = get_term_by( 'slug', $slug, $tax );
			if ( ! $term ) {
				continue;
			}
			if ( 'pa_colour' === $tax ) {
				$item['color']                     = $term->name;
				$varies['https://schema.org/color'] = 1;
			} elseif ( 'pa_screen-size' === $tax ) {
				$item['size']                      = $term->name;
				$varies['https://schema.org/size'] = 1;
			} else {
				$props[] = array( '@type' => 'PropertyValue', 'name' => wc_attribute_label( $tax ), 'value' => $term->name );
			}
		}
		if ( $props ) {
			$item['additionalProperty'] = $props;
		}
		$offer = gadgero_offer_schema( $v, $url );
		if ( $offer ) {
			$item['offers'] = $offer;
		}
		$variants[] = array_filter( $item );
	}
	if ( $varies ) {
		$base['variesBy'] = array_keys( $varies );
	}
	$base['hasVariant'] = $variants;
	return $base;
}

/* ------------------------------------------------------------------ */
/* XML sitemap (WordPress core, /wp-sitemap.xml – active once indexing is allowed) */
/* ------------------------------------------------------------------ */
add_filter(
	'wp_sitemaps_add_provider',
	fn( $provider, $name ) => 'users' === $name ? false : $provider,
	10,
	2
);
add_filter(
	'wp_sitemaps_taxonomies',
	function ( $tax ) {
		return array_intersect_key( $tax, array_flip( array( 'product_cat', 'product_brand' ) ) );
	}
);
add_filter(
	'wp_sitemaps_post_types',
	function ( $types ) {
		return array_intersect_key( $types, array_flip( array( 'page', 'product' ) ) );
	}
);
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' === $post_type && function_exists( 'wc_get_page_id' ) ) {
			$args['post__not_in'] = array_values( array_filter( array( wc_get_page_id( 'cart' ), wc_get_page_id( 'checkout' ), wc_get_page_id( 'myaccount' ) ), fn( $id ) => $id > 0 ) );
		}
		return $args;
	},
	10,
	2
);

/* ------------------------------------------------------------------ */
/* Customizer: Search Console verification                              */
/* ------------------------------------------------------------------ */
add_action(
	'customize_register',
	function ( $c ) {
		$c->add_section( 'gadgero_seo', array( 'title' => 'Gadgero – SEO', 'priority' => 160 ) );
		$c->add_setting( 'gadgero_gsc_verification', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$c->add_control( 'gadgero_gsc_verification', array( 'section' => 'gadgero_seo', 'label' => 'Google Search Console – HTML tag verification code (content="…" value only)', 'type' => 'text' ) );
	}
);

/* robots.txt (served at the domain root): keep crawlers out of the order process; the sitemap line comes from core. */
add_filter(
	'robots_txt',
	function ( $out, $public ) {
		if ( ! $public ) {
			return $out; // staging: WordPress already answers "Disallow: /"
		}
		$path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		foreach ( array( 'warenkorb/', 'kasse/', 'mein-konto/', '*?add-to-cart=', '*&add-to-cart=' ) as $p ) {
			$out .= 'Disallow: ' . $path . $p . "
";
		}
		return $out;
	},
	10,
	2
);

/* Performance: WordPress' emoji script and its CSS are not needed (system emoji render natively). */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
