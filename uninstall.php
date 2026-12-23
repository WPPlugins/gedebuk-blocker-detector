<?php
/**
 * Dijalankan saat plugin dihapus: bersihkan opsi dari database.
 *
 * @package Gedebuk-Blocker-Detector
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'gdbkbd_settings' );
