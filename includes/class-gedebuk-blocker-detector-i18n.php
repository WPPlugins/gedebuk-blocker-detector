<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GDBKBD_I18n {
	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version      = $version;
	}

	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			$this->plugin_name,
			false,
			dirname( GDBKBD_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}
