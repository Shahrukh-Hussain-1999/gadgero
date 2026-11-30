<?php
/**
 * Direct entries for New and Refurbished (brief item 03). Each opens the shop filtered by the pa_condition
 * attribute, so the two collections never mix.
 *
 * @package Gadgero
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	return;
}
$shop  = wc_get_page_permalink( 'shop' );
$count = function ( $slug ) {
	$t = get_term_by( 'slug', $slug, 'pa_condition' );
	return $t ? (int) $t->count : 0;
};
?>
<?php
if ( $count( 'refurbished' ) < 1 ) :
	// Review 30.11.2026: no refurbished devices on sale → the two entries are the real categories instead.
	$routes = array();
	foreach ( array( 'smartphones' => array( 'Apple & Samsung', 'iPhone 14 – 17 Pro Max, Galaxy S24 – S26' ), 'tablets' => array( 'Apple', 'iPad und iPad Air' ) ) as $slug => $txt ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $t && $t->count > 0 ) {
			$routes[] = array( $t, $txt );
		}
	}
	?>
<section class="routes" id="routes" aria-labelledby="routes-h">
	<div class="wrap">
		<h2 class="sr-only" id="routes-h">Kategorien</h2>
		<div class="route-grid<?php echo count( $routes ) > 1 ? '' : ' one'; ?>">
			<?php foreach ( $routes as $i => $r ) : ?>
			<a class="route <?php echo 0 === $i ? 'route-new' : 'route-ref'; ?>" href="<?php echo esc_url( get_term_link( $r[0] ) ); ?>">
				<span class="route-body">
					<span class="route-kicker"><?php echo esc_html( $r[1][0] ); ?></span>
					<b><?php echo esc_html( $r[0]->name ); ?></b>
					<span><?php echo esc_html( $r[1][1] ); ?></span>
				</span>
				<em><?php echo (int) $r[0]->count; ?> Modelle <span aria-hidden="true">&rarr;</span></em>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
	<?php
	return;
endif;
?>
<section class="routes" id="routes" aria-labelledby="routes-h">
	<div class="wrap">
		<h2 class="sr-only" id="routes-h">Neu oder Refurbished</h2>
		<div class="route-grid<?php echo $count( 'refurbished' ) > 0 ? '' : ' one'; ?>">
			<a class="route route-new" href="<?php echo esc_url( add_query_arg( 'filter_condition', 'new', $shop ) ); ?>">
				<span class="route-body">
					<span class="route-kicker">Neu</span>
					<b>Neue Geräte</b>
					<span>Originalverpackt, wo im Angebot angegeben.</span>
				</span>
				<em><?php echo (int) $count( 'new' ); ?> Geräte <span aria-hidden="true">&rarr;</span></em>
			</a>
			<?php if ( $count( 'refurbished' ) > 0 ) : // hidden while there are no refurbished devices ?>
			<a class="route route-ref" href="<?php echo esc_url( add_query_arg( 'filter_condition', 'refurbished', $shop ) ); ?>">
				<span class="route-body">
					<span class="route-kicker">Refurbished</span>
					<b>Refurbished-Geräte</b>
					<span>Geprüft, gereinigt, Daten gelöscht, Akku gemessen.</span>
				</span>
				<em><?php echo (int) $count( 'refurbished' ); ?> Geräte <span aria-hidden="true">&rarr;</span></em>
			</a>
			<?php endif; ?>
		</div>
	</div>
</section>
