<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GDBKBD_Ajax {
	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	public function handle_save_settings() {
		check_ajax_referer( 'gdbkbd_ajax_save', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Unauthorized.' ) );
		}

		$input = isset( $_POST['settings'] ) && is_array( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$clean = gdbkbd_sanitize_settings( $input );

		update_option( 'gdbkbd_settings', $clean );

		wp_send_json_success( array( 'message' => 'Settings saved.' ) );
	}
}
