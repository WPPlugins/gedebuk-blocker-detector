<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GDBKBD_Activator {
	public static function activate() {
		if ( false === get_option( 'gdbkbd_settings' ) ) {
			add_option( 'gdbkbd_settings', array() );
		}
	}
}
