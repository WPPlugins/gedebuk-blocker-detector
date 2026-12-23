<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GDBKBD {

	protected $loader;
	protected $plugin_name = 'gedebuk-blocker-detector';
	protected $version;

	public function __construct() {
		$this->version = GDBKBD_VERSION;
		$this->loader  = new GDBKBD_Loader();
	}

	public function run() {
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_ajax_hooks();

		$this->loader->run();
	}

	private function define_admin_hooks() {
		$plugin_admin = new GDBKBD_Admin( $this->get_plugin_name(), $this->version );

		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_filter( 'plugin_action_links_' . GDBKBD_PLUGIN_BASENAME, $plugin_admin, 'plugin_action_links' );
		$this->loader->add_filter( 'admin_footer_text', $plugin_admin, 'filter_admin_footer_text' );
	}

	private function define_public_hooks() {
		$plugin_public = new GDBKBD_Public( $this->get_plugin_name(), $this->version );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
	}

	private function define_ajax_hooks() {
		$plugin_ajax = new GDBKBD_Ajax( $this->get_plugin_name(), $this->version );

		$this->loader->add_action( 'wp_ajax_gdbkbd_save_settings', $plugin_ajax, 'handle_save_settings' );
	}

	public function get_plugin_name() {
		return $this->plugin_name;
	}

	public function get_version() {
		return $this->version;
	}

	public function get_loader() {
		return $this->loader;
	}
}
