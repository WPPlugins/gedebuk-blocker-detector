<?php
/**
 * Plugin Name:       Gedebuk Blocker Detector
 * Plugin URI:        https://gedebuk.dev/
 * Description:       Displays a warning popup modal to visitors who use an ad blocker on their browser.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.0
 * Author:            GedebukPress
 * Author URI:        https://gedebuk.dev/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gedebuk-blocker-detector
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GDBKBD_VERSION', '1.0.0' );
define( 'GDBKBD_PLUGIN_FILE', __FILE__ );
define( 'GDBKBD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GDBKBD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'GDBKBD_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Ambil semua pengaturan default.
 *
 * @return array
 */
function gdbkbd_default_settings() {
	return array(
		'title'              => __( 'Ad Blocker Detected', 'gedebuk-blocker-detector' ),
		'content'            => __( 'Please disable your ad blocker to support this website and continue browsing.', 'gedebuk-blocker-detector' ),
		'button_text'        => __( 'I Understand', 'gedebuk-blocker-detector' ),
		'title_color'        => '#ffffff',
		'content_color'      => '#9b9bb0',
		'button_bg'          => '#a855f7',
		'button_text_color'  => '#ffffff',
		'overlay_color'      => 'rgba(11, 11, 20, 0.85)',
		'box_bg'             => '#0b0b14',
		'box_width'          => '440',
		'button_action'      => 'close',
		'enabled'            => '1',
		'show_credit'        => '0',
	);
}

/**
 * Ambil nilai opsi dengan fallback default.
 *
 * @param string $key     Kunci opsi.
 * @param mixed  $default Nilai bawaan.
 * @return mixed
 */
function gdbkbd_get_option( $key, $default = '' ) {
	$options = get_option( 'gdbkbd_settings', array() );

	if ( is_array( $options ) && isset( $options[ $key ] ) && '' !== $options[ $key ] ) {
		return $options[ $key ];
	}

	return $default;
}

/**
 * Sanitasi seluruh input pengaturan sebelum disimpan.
 *
 * @param array $input Data mentah dari form.
 * @return array Data yang sudah dibersihkan.
 */
function gdbkbd_sanitize_settings( $input ) {
	$clean = array();

	$clean['title']             = isset( $input['title'] ) ? sanitize_text_field( $input['title'] ) : '';
	$clean['content']           = isset( $input['content'] ) ? sanitize_textarea_field( $input['content'] ) : '';
	$clean['button_text']       = isset( $input['button_text'] ) ? sanitize_text_field( $input['button_text'] ) : '';
	$clean['title_color']       = isset( $input['title_color'] ) ? sanitize_hex_color( $input['title_color'] ) : '';
	$clean['content_color']     = isset( $input['content_color'] ) ? sanitize_hex_color( $input['content_color'] ) : '';
	$clean['button_bg']         = isset( $input['button_bg'] ) ? sanitize_hex_color( $input['button_bg'] ) : '';
	$clean['button_text_color'] = isset( $input['button_text_color'] ) ? sanitize_hex_color( $input['button_text_color'] ) : '';
	$clean['overlay_color']     = gdbkbd_sanitize_overlay_color( isset( $input['overlay_color'] ) ? $input['overlay_color'] : '' );
	$clean['box_bg']            = isset( $input['box_bg'] ) ? sanitize_hex_color( $input['box_bg'] ) : '';
	$clean['box_width']         = isset( $input['box_width'] ) ? min( 900, max( 280, absint( $input['box_width'] ) ) ) : 440;
	$clean['button_action']     = isset( $input['button_action'] ) && 'refresh' === $input['button_action'] ? 'refresh' : 'close';
	$clean['enabled']           = isset( $input['enabled'] ) && '1' === $input['enabled'] ? '1' : '0';
	$clean['show_credit']       = isset( $input['show_credit'] ) && '1' === $input['show_credit'] ? '1' : '0';

	// Field teks/warna tidak boleh kosong: fallback ke default agar
	// data rusak tidak pernah tersimpan permanen.
	$defaults = gdbkbd_default_settings();
	foreach ( array( 'title', 'content', 'button_text', 'title_color', 'content_color', 'button_bg', 'button_text_color', 'box_bg' ) as $text_key ) {
		if ( '' === $clean[ $text_key ] ) {
			$clean[ $text_key ] = $defaults[ $text_key ];
		}
	}

	return $clean;
}

/**
 * Sanitasi warna overlay: hanya terima format hex atau rgb()/rgba().
 *
 * @param string $value Nilai mentah dari input.
 * @return string Warna yang valid, atau default bila tidak valid.
 */
function gdbkbd_sanitize_overlay_color( $value ) {
	$value = sanitize_text_field( $value );

	// Format hex: #rgb atau #rrggbb
	if ( preg_match( '/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value ) ) {
		return $value;
	}

	// Format rgb()/rgba() dengan komponen numerik
	if ( preg_match( '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(?:,\s*(?:0|1|0?\.\d+)\s*)?\)$/', $value ) ) {
		return $value;
	}

	// Tidak valid -> kembalikan default
	$defaults = gdbkbd_default_settings();
	return $defaults['overlay_color'];
}

require_once GDBKBD_PLUGIN_DIR . 'includes/class-gedebuk-blocker-detector-loader.php';
require_once GDBKBD_PLUGIN_DIR . 'includes/class-gedebuk-blocker-detector-admin.php';
require_once GDBKBD_PLUGIN_DIR . 'includes/class-gedebuk-blocker-detector-public.php';
require_once GDBKBD_PLUGIN_DIR . 'includes/class-gedebuk-blocker-detector-ajax.php';
require_once GDBKBD_PLUGIN_DIR . 'includes/class-gedebuk-blocker-detector.php';
require_once GDBKBD_PLUGIN_DIR . 'includes/class-gedebuk-blocker-detector-activator.php';
require_once GDBKBD_PLUGIN_DIR . 'includes/class-gedebuk-blocker-detector-deactivator.php';

register_activation_hook( __FILE__, array( 'GDBKBD_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'GDBKBD_Deactivator', 'deactivate' ) );

/**
 * Menjalankan plugin.
 */
function gdbkbd_run() {
	$plugin = new GDBKBD();
	$plugin->run();
}
gdbkbd_run();
