<?php
/**
 * Technical data per catalogue code (review 30.11.2026, point 3), German, from official manufacturer sources:
 * samsung.com/de spec tables + Samsung Newsroom, apple.com/de + support.apple.com/de-de.
 * Rows: "Gruppe | Merkmal | Wert". 'hl' = short German highlight line (short description / meta description).
 * Box contents marked (*) follow the manufacturer's standard German retail box; the team checks them against the
 * delivered stock (docs/PRODUCT-STATUS.md).
 *
 * @package Gadgero
 */

defined( 'ABSPATH' ) || exit;

/** Samsung rows from compact values. */
function gadgero_spec_samsung( array $s ) {
	$rows = array(
		'Display | Größe | ' . $s['disp'],
		'Display | Typ / Auflösung | Dynamic AMOLED 2X, ' . $s['res'] . ', bis zu 120 Hz',
		'Leistung | Prozessor | ' . $s['cpu'],
		'Leistung | Arbeitsspeicher | ' . $s['ram'],
		'Kamera | Rückkamera | ' . $s['cam'],
		'Kamera | Zoom | ' . $s['zoom'],
		'Kamera | Frontkamera | ' . $s['front'],
		'Konnektivität | Mobilfunk | 5G, LTE',
		'Konnektivität | SIM | Dual-SIM (Nano-SIM und eSIM)',
		'Konnektivität | WLAN | ' . $s['wlan'],
		'Konnektivität | Bluetooth | ' . $s['bt'],
		'Konnektivität | Anschluss | USB Typ-C (' . $s['usb'] . ')',
		'Akku | Kapazität | ' . $s['mah'] . ' mAh (typisch)',
		'Abmessungen & Gewicht | Höhe × Breite × Tiefe | ' . $s['dim'] . ' mm',
		'Abmessungen & Gewicht | Gewicht | ' . $s['g'] . ' g',
		'Abmessungen & Gewicht | Wasser- und Staubschutz | IP68',
		'Lieferumfang | Im Karton | ' . ( $s['box'] ?? 'Smartphone, USB-C-Datenkabel, SIM-Werkzeug, Kurzanleitung; kein Netzteil (*)' ),
	);
	if ( ! empty( $s['extra'] ) ) {
		array_splice( $rows, 3, 0, (array) $s['extra'] );
	}
	return $rows;
}

/** Apple iPhone rows from compact values. */
function gadgero_spec_iphone( array $s ) {
	return array_values(
		array_filter(
			array(
				'Display | Typ | Super Retina XDR Display (OLED)' . ( empty( $s['promo'] ) ? '' : ', ProMotion bis 120 Hz' . ( empty( $s['aod'] ) ? '' : ', Always-On' ) ),
				'Display | Größe | ' . $s['disp'],
				'Display | Auflösung | ' . $s['res'],
				'Leistung | Chip | ' . $s['chip'],
				'Kamera | Rückkamera | ' . $s['cam'],
				'Kamera | Frontkamera | ' . $s['front'],
				'Konnektivität | Mobilfunk | 5G' . ( empty( $s['modem'] ) ? '' : ' (' . $s['modem'] . ')' ),
				'Konnektivität | WLAN | ' . $s['wlan'],
				'Konnektivität | Bluetooth | ' . $s['bt'],
				'Konnektivität | SIM | Dual-SIM (Nano-SIM und eSIM)',
				'Konnektivität | Anschluss | ' . $s['port'],
				'Abmessungen & Gewicht | Höhe × Breite × Tiefe | ' . $s['dim'] . ' mm',
				'Abmessungen & Gewicht | Gewicht | ' . $s['g'] . ' g',
				'Abmessungen & Gewicht | Wasser- und Staubschutz | IP68 (IEC 60529)',
				'Lieferumfang | Im Karton | ' . $s['box'],
			)
		)
	);
}

/** code => [ src, hl, rows ]. */
function gadgero_spec_library_v6() {
	$nr24  = 'https://news.samsung.com/global/enter-the-new-era-of-mobile-ai-with-samsung-galaxy-s24-series';
	$s24c  = '50 MP Weitwinkel (ƒ/1.8, OIS), 12 MP Ultraweitwinkel (ƒ/2.2), 10 MP Tele (ƒ/2.4)';
	$s25c  = '50 MP Weitwinkel, 12 MP Ultraweitwinkel, 10 MP Tele';
	$fec   = '50 MP Weitwinkel, 12 MP Ultraweitwinkel, 8 MP Tele';
	$ultc  = '200 MP Weitwinkel, 50 MP Ultraweitwinkel, 50 MP Tele (5-fach), 10 MP Tele (3-fach)';
	$z3    = '3-fach optisch, bis zu 30-fach digital';
	$z35   = '3- und 5-fach optisch, bis zu 100-fach digital';
	$w7    = 'WLAN 7 (802.11be), 2,4 / 5 / 6 GHz';
	$w6e   = 'WLAN 6E (802.11ax), 2,4 / 5 / 6 GHz';
	$spen  = 'Smartphone mit integriertem S Pen, USB-C-Datenkabel, SIM-Werkzeug, Kurzanleitung; kein Netzteil (*)';
	$ipbox = 'iPhone, USB-C Ladekabel (1 m), Dokumentation';
	$sd    = 'https://www.samsung.com/de/smartphones/';

	return array(
		/* ---- Samsung ---- */
		'S24'    => array(
			'src'  => $nr24,
			'hl'   => '6,2 Zoll Dynamic AMOLED 2X (120 Hz), 50 MP Triple-Kamera, 8 GB RAM, 4.000 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,2 Zoll (15,7 cm)', 'res' => 'FHD+', 'cpu' => 'Exynos 2400 (Europa)', 'ram' => '8 GB', 'cam' => $s24c, 'zoom' => '3-fach optisch', 'front' => '12 MP (ƒ/2.2)', 'wlan' => 'WLAN 6E', 'bt' => 'Bluetooth 5.3', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.000', 'dim' => '147,0 × 70,6 × 7,6', 'g' => '167' ) ),
		),
		'S24P'   => array(
			'src'  => $nr24,
			'hl'   => '6,7 Zoll QHD+ Dynamic AMOLED 2X (120 Hz), 50 MP Triple-Kamera, 12 GB RAM, 4.900 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,7 Zoll (17,0 cm)', 'res' => 'QHD+', 'cpu' => 'Exynos 2400 (Europa)', 'ram' => '12 GB', 'cam' => $s24c, 'zoom' => '3-fach optisch', 'front' => '12 MP (ƒ/2.2)', 'wlan' => 'WLAN 6E', 'bt' => 'Bluetooth 5.3', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.900', 'dim' => '158,5 × 75,9 × 7,7', 'g' => '196' ) ),
		),
		'S24FE'  => array(
			'src'  => $sd . 'galaxy-s/galaxy-s24-fe-blue-128gb-sm-s721blbdeub/',
			'hl'   => '6,7 Zoll Dynamic AMOLED 2X (120 Hz), 50 MP Triple-Kamera mit 3-fach Zoom, 8 GB RAM, 4.700 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,7 Zoll (17,01 cm)', 'res' => '2.340 × 1.080 Pixel (FHD+)', 'cpu' => 'Deca-Core, bis zu 3,1 GHz', 'ram' => '8 GB', 'cam' => $fec, 'zoom' => $z3, 'front' => '10 MP', 'wlan' => $w6e, 'bt' => 'Bluetooth 5.3', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.700', 'dim' => '162,0 × 77,3 × 8,0', 'g' => '213' ) ),
		),
		'S24U'   => array(
			'src'  => $nr24,
			'hl'   => '6,8 Zoll QHD+ Display, Titanrahmen, 200 MP Quad-Kamera, integrierter S Pen, 12 GB RAM, 5.000 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,8 Zoll (17,3 cm)', 'res' => 'QHD+', 'cpu' => 'Snapdragon 8 Gen 3 for Galaxy', 'ram' => '12 GB', 'cam' => '200 MP Weitwinkel (ƒ/1.7, OIS), 12 MP Ultraweitwinkel (ƒ/2.2), 50 MP Tele 5-fach (ƒ/3.4, OIS), 10 MP Tele 3-fach (ƒ/2.4, OIS)', 'zoom' => '3- und 5-fach optisch', 'front' => '12 MP (ƒ/2.2)', 'wlan' => 'WLAN 7', 'bt' => 'Bluetooth 5.3', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '5.000', 'dim' => '162,3 × 79,0 × 8,6', 'g' => '232', 'box' => $spen, 'extra' => 'Gehäuse | Rahmen | Titan' ) ),
		),
		'S25'    => array(
			'src'  => $sd . 'galaxy-s25/specs/',
			'hl'   => '6,2 Zoll Dynamic AMOLED 2X (120 Hz), Snapdragon 8 Elite for Galaxy, 12 GB RAM, 50 MP Triple-Kamera.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,2 Zoll (15,64 cm)', 'res' => '2.340 × 1.080 Pixel (FHD+)', 'cpu' => 'Snapdragon 8 Elite for Galaxy (Octa-Core, bis zu 4,47 GHz)', 'ram' => '12 GB', 'cam' => $s25c, 'zoom' => $z3, 'front' => '12 MP', 'wlan' => $w7, 'bt' => 'Bluetooth 5.4', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.000', 'dim' => '146,9 × 70,5 × 7,2', 'g' => '162' ) ),
		),
		'S25P'   => array(
			'src'  => $sd . 'galaxy-s25/specs/',
			'hl'   => '6,7 Zoll QHD+ Dynamic AMOLED 2X (120 Hz), Snapdragon 8 Elite for Galaxy, 12 GB RAM, 4.900 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,7 Zoll (16,91 cm)', 'res' => '3.120 × 1.440 Pixel (QHD+)', 'cpu' => 'Snapdragon 8 Elite for Galaxy (Octa-Core, bis zu 4,47 GHz)', 'ram' => '12 GB', 'cam' => $s25c, 'zoom' => $z3, 'front' => '12 MP', 'wlan' => $w7, 'bt' => 'Bluetooth 5.4', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.900', 'dim' => '158,4 × 75,8 × 7,3', 'g' => '190' ) ),
		),
		'S25FE'  => array(
			'src'  => $sd . 'galaxy-s/galaxy-s25-fe-jetblack-128gb-sm-s731bzkdeub/',
			'hl'   => '6,7 Zoll Dynamic AMOLED 2X (120 Hz), 50 MP Triple-Kamera mit 3-fach Zoom, 8 GB RAM, 4.900 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,7 Zoll (17,11 cm)', 'res' => '2.340 × 1.080 Pixel (FHD+)', 'cpu' => 'Deca-Core, bis zu 3,2 GHz', 'ram' => '8 GB', 'cam' => $fec, 'zoom' => $z3, 'front' => '12 MP', 'wlan' => $w6e, 'bt' => 'Bluetooth 5.4', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.900', 'dim' => '161,3 × 76,6 × 7,4', 'g' => '190' ) ),
		),
		'S25U'   => array(
			'src'  => $sd . 'galaxy-s25-ultra/specs/',
			'hl'   => '6,9 Zoll QHD+ Display, Titanrahmen, 200 MP Quad-Kamera, integrierter S Pen, 12 GB RAM, 5.000 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,9 Zoll (17,42 cm)', 'res' => '3.120 × 1.440 Pixel (QHD+)', 'cpu' => 'Snapdragon 8 Elite for Galaxy (Octa-Core, bis zu 4,47 GHz)', 'ram' => '12 GB', 'cam' => $ultc, 'zoom' => $z35, 'front' => '12 MP', 'wlan' => $w7, 'bt' => 'Bluetooth 5.4', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '5.000', 'dim' => '162,8 × 77,6 × 8,2', 'g' => '218', 'box' => $spen, 'extra' => 'Gehäuse | Rahmen | Titan' ) ),
		),
		'S26'    => array(
			'src'  => $sd . 'galaxy-s26/specs/',
			'hl'   => '6,3 Zoll Dynamic AMOLED 2X (120 Hz), 12 GB RAM, 50 MP Triple-Kamera, 4.300 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,3 Zoll (15,93 cm)', 'res' => '2.340 × 1.080 Pixel (FHD+)', 'cpu' => 'Deca-Core, bis zu 3,8 GHz', 'ram' => '12 GB', 'cam' => $s25c, 'zoom' => $z3, 'front' => '12 MP', 'wlan' => $w7, 'bt' => 'Bluetooth 5.4', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.300', 'dim' => '149,6 × 71,7 × 7,2', 'g' => '167' ) ),
		),
		'S26P'   => array(
			'src'  => $sd . 'galaxy-s26/specs/',
			'hl'   => '6,7 Zoll QHD+ Dynamic AMOLED 2X (120 Hz), 12 GB RAM, Triple-Kamera mit 3-fach Zoom, 4.900 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,7 Zoll (16,91 cm)', 'res' => '3.120 × 1.440 Pixel (QHD+)', 'cpu' => 'Deca-Core, bis zu 3,8 GHz', 'ram' => '12 GB', 'cam' => 'Triple-Kamera (Weitwinkel, Ultraweitwinkel, Tele)', 'zoom' => $z3, 'front' => '12 MP', 'wlan' => $w7, 'bt' => 'Bluetooth 6.0', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '4.900', 'dim' => '158,4 × 75,8 × 7,3', 'g' => '190' ) ),
		),
		'S26FE'  => array(
			'src'  => $sd . 'galaxy-s/galaxy-s26-fe-pistachio-128gb-sm-s741blgdeub/',
			'hl'   => '6,7 Zoll Dynamic AMOLED 2X (120 Hz), 50 MP Triple-Kamera mit 3-fach Zoom, 8 GB RAM, 4.900 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,7 Zoll (17,11 cm)', 'res' => '2.340 × 1.080 Pixel (FHD+)', 'cpu' => 'Deca-Core, bis zu 3,3 GHz', 'ram' => '8 GB', 'cam' => $fec, 'zoom' => $z3, 'front' => '12 MP', 'wlan' => $w6e, 'bt' => 'Bluetooth 5.4', 'usb' => 'USB 2.0', 'mah' => '4.900', 'dim' => '161,6 × 76,9 × 7,4', 'g' => '193' ) ),
		),
		'S26U'   => array(
			'src'  => $sd . 'galaxy-s26-ultra/specs/',
			'hl'   => '6,9 Zoll QHD+ Display, Snapdragon 8 Elite Gen 5 for Galaxy, 200 MP Quad-Kamera, integrierter S Pen, 5.000 mAh Akku.',
			'rows' => gadgero_spec_samsung( array( 'disp' => '6,9 Zoll (17,49 cm)', 'res' => '3.120 × 1.440 Pixel (QHD+)', 'cpu' => 'Snapdragon 8 Elite Gen 5 for Galaxy (Octa-Core, bis zu 4,74 GHz)', 'ram' => '12 GB', 'cam' => $ultc, 'zoom' => $z35, 'front' => '12 MP', 'wlan' => $w7, 'bt' => 'Bluetooth 6.0', 'usb' => 'USB 3.2 Gen. 1', 'mah' => '5.000', 'dim' => '163,6 × 78,1 × 7,9', 'g' => '214', 'box' => $spen ) ),
		),

		/* ---- Apple iPhone ---- */
		'IP14'   => array(
			'src'  => 'https://support.apple.com/kb/SP873?locale=de_DE',
			'hl'   => '6,1 Zoll Super Retina XDR Display, A15 Bionic Chip, 12 MP Dual-Kamera, Face ID.',
			'rows' => gadgero_spec_iphone( array( 'disp' => '6,1 Zoll (15,5 cm Diagonale)', 'res' => '2532 × 1170 Pixel bei 460 ppi', 'chip' => 'A15 Bionic (6-Core CPU, 5-Core GPU)', 'cam' => '12 MP Hauptkamera (ƒ/1.5), 12 MP Ultraweitwinkel (ƒ/2.4)', 'front' => '12 MP TrueDepth (ƒ/1.9)', 'wlan' => 'WLAN 6 (802.11ax)', 'bt' => '5.3', 'port' => 'Lightning', 'dim' => '146,7 × 71,5 × 7,80', 'g' => '172', 'box' => 'iPhone, USB-C auf Lightning Kabel, Dokumentation' ) ),
		),
		'IP16E'  => array(
			'src'  => 'https://support.apple.com/de-de/122208',
			'hl'   => '6,1 Zoll Super Retina XDR Display, A18 Chip, 48 MP Fusion Kamera, USB-C.',
			'rows' => gadgero_spec_iphone( array( 'disp' => '6,1 Zoll (15,5 cm Diagonale)', 'res' => '2532 × 1170 Pixel bei 460 ppi', 'chip' => 'A18 (6-Core CPU, 4-Core GPU)', 'cam' => '48 MP Fusion (26 mm, ƒ/1.6) mit 12 MP 2x Telefoto-Option', 'front' => '12 MP TrueDepth (ƒ/1.9)', 'wlan' => 'WLAN 6 (802.11ax)', 'bt' => '5.3', 'port' => 'USB-C (USB 2)', 'dim' => '146,7 × 71,5 × 7,80', 'g' => '167', 'box' => $ipbox ) ),
		),
		'IP16PL' => array(
			'src'  => 'https://support.apple.com/de-de/121030',
			'hl'   => '6,7 Zoll Super Retina XDR Display, A18 Chip, 48 MP Fusion Kamera, Kamerasteuerung.',
			'rows' => gadgero_spec_iphone( array( 'disp' => '6,7 Zoll (17,0 cm Diagonale)', 'res' => '2796 × 1290 Pixel bei 460 ppi', 'chip' => 'A18 (6-Core CPU, 5-Core GPU)', 'cam' => '48 MP Fusion (ƒ/1.6), 12 MP Ultraweitwinkel (ƒ/2.2)', 'front' => '12 MP TrueDepth (ƒ/1.9)', 'wlan' => 'WLAN 7 (802.11be)', 'bt' => '5.3', 'port' => 'USB-C (USB 2)', 'dim' => '160,9 × 77,8 × 7,80', 'g' => '199', 'box' => $ipbox ) ),
		),
		'IP16PR' => array(
			'src'  => 'https://support.apple.com/de-de/121031',
			'hl'   => '6,3 Zoll ProMotion Display, A18 Pro Chip, 48 MP Fusion Kamera mit 5-fach Tele, Titangehäuse.',
			'rows' => gadgero_spec_iphone( array( 'promo' => 1, 'aod' => 1, 'disp' => '6,3 Zoll (16,0 cm Diagonale)', 'res' => '2622 × 1206 Pixel bei 460 ppi', 'chip' => 'A18 Pro (6-Core CPU, 6-Core GPU)', 'cam' => '48 MP Fusion (ƒ/1.78), 48 MP Ultraweitwinkel (ƒ/2.2), 12 MP 5x Tele (120 mm, ƒ/2.8)', 'front' => '12 MP TrueDepth (ƒ/1.9)', 'wlan' => 'WLAN 7 (802.11be)', 'bt' => '5.3', 'port' => 'USB-C (USB 3, bis zu 10 Gbit/s)', 'dim' => '149,6 × 71,5 × 8,25', 'g' => '199', 'box' => $ipbox ) ),
		),
		'IP16PM' => array(
			'src'  => 'https://support.apple.com/de-de/121032',
			'hl'   => '6,9 Zoll ProMotion Display, A18 Pro Chip, 48 MP Fusion Kamera mit 5-fach Tele, Titangehäuse.',
			'rows' => gadgero_spec_iphone( array( 'promo' => 1, 'aod' => 1, 'disp' => '6,9 Zoll (17,5 cm Diagonale)', 'res' => '2868 × 1320 Pixel bei 460 ppi', 'chip' => 'A18 Pro (6-Core CPU, 6-Core GPU)', 'cam' => '48 MP Fusion (ƒ/1.78), 48 MP Ultraweitwinkel (ƒ/2.2), 12 MP 5x Tele (120 mm, ƒ/2.8)', 'front' => '12 MP TrueDepth (ƒ/1.9)', 'wlan' => 'WLAN 7 (802.11be)', 'bt' => '5.3', 'port' => 'USB-C (USB 3, bis zu 10 Gbit/s)', 'dim' => '163,0 × 77,6 × 8,25', 'g' => '227', 'box' => $ipbox ) ),
		),
		'IP17'   => array(
			'src'  => 'https://www.apple.com/de/iphone-17/specs/',
			'hl'   => '6,3 Zoll ProMotion Display (120 Hz), A19 Chip, zwei 48 MP Fusion Kameras, 18 MP Center Stage Frontkamera.',
			'rows' => gadgero_spec_iphone( array( 'promo' => 1, 'disp' => '6,3 Zoll (16,0 cm Diagonale)', 'res' => '2622 × 1206 Pixel bei 460 ppi', 'chip' => 'A19 (6-Core CPU, 5-Core GPU)', 'cam' => '48 MP Fusion (ƒ/1.6), 48 MP Fusion Ultraweitwinkel (ƒ/2.2)', 'front' => '18 MP Center Stage (ƒ/1.9)', 'wlan' => 'WLAN 7 (802.11be)', 'bt' => '6', 'port' => 'USB-C (USB 2)', 'dim' => '149,6 × 71,5 × 7,95', 'g' => '177', 'box' => $ipbox ) ),
		),
		'IP17E'  => array(
			'src'  => 'https://support.apple.com/de-de/126470',
			'hl'   => '6,1 Zoll Super Retina XDR Display, A19 Chip, 48 MP Fusion Kamera, Apple C1X Modem.',
			'rows' => gadgero_spec_iphone( array( 'disp' => '6,1 Zoll (15,5 cm Diagonale)', 'res' => '2532 × 1170 Pixel bei 460 ppi', 'chip' => 'A19 (6-Core CPU, 4-Core GPU)', 'cam' => '48 MP Fusion mit 12 MP 2x Telefoto-Option', 'front' => '12 MP TrueDepth', 'modem' => 'Apple C1X', 'wlan' => 'WLAN 6 (802.11ax)', 'bt' => '5.3', 'port' => 'USB-C (USB 2)', 'dim' => '146,7 × 71,5 × 7,80', 'g' => '170', 'box' => $ipbox ) ),
		),
		'IP17PR' => array(
			'src'  => 'https://support.apple.com/de-de/125090',
			'hl'   => '6,3 Zoll ProMotion Display, A19 Pro Chip, drei 48 MP Fusion Kameras mit 4-fach Tele, 18 MP Center Stage Frontkamera.',
			'rows' => gadgero_spec_iphone( array( 'promo' => 1, 'aod' => 1, 'disp' => '6,3 Zoll (16,0 cm Diagonale)', 'res' => '2622 × 1206 Pixel bei 460 ppi', 'chip' => 'A19 Pro', 'cam' => '48 MP Fusion (ƒ/1.78), 48 MP Fusion Ultraweitwinkel (ƒ/2.2), 48 MP Fusion Tele 4x (100 mm, ƒ/2.8)', 'front' => '18 MP Center Stage', 'wlan' => 'WLAN 7 (Apple N1)', 'bt' => '6', 'port' => 'USB-C (USB 3, bis zu 10 Gbit/s)', 'dim' => '150,0 × 71,9 × 8,75', 'g' => '204', 'box' => $ipbox ) ),
		),
		'IP17PM' => array(
			'src'  => 'https://support.apple.com/de-de/125091',
			'hl'   => '6,9 Zoll ProMotion Display, A19 Pro Chip, drei 48 MP Fusion Kameras mit 4-fach Tele, 18 MP Center Stage Frontkamera.',
			'rows' => gadgero_spec_iphone( array( 'promo' => 1, 'aod' => 1, 'disp' => '6,9 Zoll (17,5 cm Diagonale)', 'res' => '2868 × 1320 Pixel bei 460 ppi', 'chip' => 'A19 Pro', 'cam' => '48 MP Fusion (ƒ/1.78), 48 MP Fusion Ultraweitwinkel (ƒ/2.2), 48 MP Fusion Tele 4x (100 mm, ƒ/2.8)', 'front' => '18 MP Center Stage', 'wlan' => 'WLAN 7 (Apple N1)', 'bt' => '6', 'port' => 'USB-C (USB 3, bis zu 10 Gbit/s)', 'dim' => '163,4 × 78,0 × 8,75', 'g' => '231', 'box' => $ipbox ) ),
		),

		/* ---- Apple iPad ---- */
		'IPAD10' => array(
			'src'  => 'https://support.apple.com/kb/SP884?locale=de_DE',
			'hl'   => '10,9 Zoll Liquid Retina Display, A14 Bionic Chip, 12 MP Frontkamera im Querformat, USB-C.',
			'rows' => array(
				'Display | Typ | Liquid Retina Display (IPS)',
				'Display | Größe | 10,9 Zoll (27,7 cm Diagonale)',
				'Display | Auflösung | 2360 × 1640 Pixel bei 264 ppi',
				'Leistung | Chip | A14 Bionic',
				'Kamera | Rückkamera | 12 MP Weitwinkel (ƒ/1.8)',
				'Kamera | Frontkamera | 12 MP Center Stage, im Querformat (ƒ/2.4)',
				'Konnektivität | WLAN | WLAN 6 (802.11ax)',
				'Konnektivität | Bluetooth | 5.2',
				'Konnektivität | Anschluss | USB-C',
				'Abmessungen & Gewicht | Höhe × Breite × Tiefe | 248,6 × 179,5 × 7,0 mm',
				'Abmessungen & Gewicht | Gewicht | 477 g',
				'Lieferumfang | Im Karton | iPad, USB-C Ladekabel (1 m); Netzteil je nach Lieferversion (*)',
			),
		),
		'IPAD11' => array(
			'src'  => 'https://www.apple.com/de/ipad-11/specs/',
			'hl'   => '11 Zoll Liquid Retina Display, A16 Chip, 12 MP Center Stage Frontkamera im Querformat, USB-C.',
			'rows' => array(
				'Allgemein | Modell | iPad (A16), 2025 – Nachfolger des iPad (10. Generation)',
				'Display | Typ | Liquid Retina Display (IPS)',
				'Display | Größe | 11 Zoll (10,86 Zoll Diagonale)',
				'Display | Auflösung | 2360 × 1640 Pixel bei 264 ppi',
				'Leistung | Chip | A16 (5-Core CPU, 4-Core GPU)',
				'Kamera | Rückkamera | 12 MP Weitwinkel (ƒ/1.8)',
				'Kamera | Frontkamera | 12 MP Center Stage, im Querformat (ƒ/2.4)',
				'Konnektivität | WLAN | WLAN 6 (802.11ax)',
				'Konnektivität | Bluetooth | 5.3',
				'Konnektivität | Anschluss | USB-C',
				'Abmessungen & Gewicht | Höhe × Breite × Tiefe | 248,6 × 179,5 × 7,0 mm',
				'Abmessungen & Gewicht | Gewicht | 477 g',
				'Lieferumfang | Im Karton | iPad, USB-C Ladekabel (1 m)',
			),
		),
	);
}

/** Highlight lines for products whose rows come from the older spec library (v2 / v3). */
function gadgero_spec_highlights_old() {
	return array(
		'IP15'  => '6,1 Zoll Super Retina XDR Display, A16 Bionic Chip, 48 MP Hauptkamera, USB-C.',
		'IP16'  => '6,1 Zoll Super Retina XDR Display, A18 Chip, 48 MP Fusion Kamera, Kamerasteuerung.',
		'AIRM3' => 'Apple M3 Chip, 8 GB Arbeitsspeicher, Liquid Retina Display in 11 oder 13 Zoll, USB-C mit bis zu 10 Gbit/s.',
		'AIRM4' => 'Apple M4 Chip, 12 GB Arbeitsspeicher, Liquid Retina Display in 11 oder 13 Zoll, WLAN 7.',
	);
}
