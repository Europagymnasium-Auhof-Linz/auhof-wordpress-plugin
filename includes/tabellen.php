<?php
/**
 * Tabellen-Blöcke am Handy: Spaltenbreite nach dem Inhalt statt gleich breiter Spalten.
 *
 * Neue Tabellen-Blöcke haben in WordPress „Feste Breite der Tabellenzellen“ eingeschaltet.
 * Auf schmalen Bildschirmen werden lange Wörter dadurch mitten im Wort getrennt.
 * Die Regeln stehen in assets/tabellen.css.
 *
 * @package Auhof_Schulseiten
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stil an den Tabellen-Block hängen: WordPress lädt ihn nur auf Seiten, die eine Tabelle enthalten.
 */
function auhof_tabellen_stil() {
	wp_enqueue_block_style(
		'core/table',
		array(
			'handle' => 'auhof-tabellen',
			'src'    => AUHOF_SCHULSEITEN_URL . 'assets/tabellen.css',
			'path'   => AUHOF_SCHULSEITEN_PFAD . 'assets/tabellen.css',
			'ver'    => AUHOF_SCHULSEITEN_VERSION,
		)
	);
}
add_action( 'init', 'auhof_tabellen_stil' );
