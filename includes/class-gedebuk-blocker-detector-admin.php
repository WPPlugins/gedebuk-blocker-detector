<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GDBKBD_Admin {

	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	public function add_admin_menu() {
		add_submenu_page(
			'options-general.php',
			__( 'Gedebuk Blocker Detector', 'gedebuk-blocker-detector' ),
			__( 'Gedebuk Blocker Detector', 'gedebuk-blocker-detector' ),
			'manage_options',
			'gedebuk-blocker-detector',
			array( $this, 'render_admin_page' )
		);
	}

	public function is_plugin_page() {
		if ( ! function_exists( 'get_current_screen' ) ) {
			return false;
		}
		$screen = get_current_screen();
		return $screen && false !== strpos( $screen->id, 'gedebuk-blocker-detector' );
	}

	public function filter_admin_footer_text( $text ) {
		if ( ! $this->is_plugin_page() ) {
			return $text;
		}
		return $text . ' <span id="gedebuk-blocker-detector-credit">' . esc_html__( 'Gedebuk Blocker Detector — Built with ', 'gedebuk-blocker-detector' )
			. '<a class="gdbkbd-credit-brand" href="https://gedebuk.dev/" target="_blank" rel="noopener noreferrer"><span class="gdbkbd-credit-white">Gedebuk</span><span class="gdbkbd-credit-accent">Press</span></a></span>';
	}

	public function plugin_action_links( $links ) {
		$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=gedebuk-blocker-detector' ) ) . '">' . esc_html__( 'Settings', 'gedebuk-blocker-detector' ) . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}

	public function register_settings() {
		register_setting(
			'gdbkbd_settings_group',
			'gdbkbd_settings',
			array( 'sanitize_callback' => 'gdbkbd_sanitize_settings' )
		);
	}

	public function enqueue_styles( $hook ) {
		if ( 'settings_page_gedebuk-blocker-detector' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'gdbkbd-spectrum-css',
			GDBKBD_PLUGIN_URL . 'admin/assets/css/spectrum.css',
			array(),
			'1.8.1'
		);
		wp_enqueue_style(
			'gdbkbd-admin-css',
			GDBKBD_PLUGIN_URL . 'admin/assets/css/gedebuk-blocker-detector-admin.css',
			array(),
			$this->version
		);


		wp_enqueue_style(
			'gdbkbd-modal-css',
			GDBKBD_PLUGIN_URL . 'public/assets/css/gedebuk-blocker-detector-modal.css',
			array(),
			$this->version
		);
	}

	public function enqueue_scripts( $hook ) {
		if ( 'settings_page_gedebuk-blocker-detector' !== $hook ) {
			return;
		}

		wp_enqueue_script(
			'gdbkbd-spectrum-js',
			GDBKBD_PLUGIN_URL . 'admin/assets/js/spectrum.js',
			array( 'jquery' ),
			'1.8.1',
			true
		);

		wp_enqueue_script(
			'gdbkbd-admin-js',
			GDBKBD_PLUGIN_URL . 'admin/assets/js/gedebuk-blocker-detector-admin.js',
			array( 'jquery', 'gdbkbd-spectrum-js' ),
			$this->version,
			true
		);

		wp_localize_script(
			'gdbkbd-admin-js',
			'gdbkbdAdmin',
			array(
				'defaults' => gdbkbd_default_settings(),
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'gdbkbd_ajax_save' ),
			)
		);
	}

	public function render_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$defaults = gdbkbd_default_settings();
		$settings = wp_parse_args( get_option( 'gdbkbd_settings', array() ), $defaults );

		foreach ( $settings as $setting_key => $setting_value ) {
			if ( '' === $setting_value && isset( $defaults[ $setting_key ] ) ) {
				$settings[ $setting_key ] = $defaults[ $setting_key ];
			}
		}

		require GDBKBD_PLUGIN_DIR . 'admin/partials/settings.php';
	}
}
