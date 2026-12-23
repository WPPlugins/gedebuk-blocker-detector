<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GDBKBD_Public {

	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	public function enqueue_styles() {
		if ( is_admin() || '1' !== gdbkbd_get_option( 'enabled', '1' ) ) {
			return;
		}

		wp_enqueue_style(
			'gdbkbd-modal-css',
			GDBKBD_PLUGIN_URL . 'public/assets/css/gedebuk-blocker-detector-modal.css',
			array(),
			GDBKBD_VERSION
		);
	}

	public function enqueue_scripts() {
		if ( is_admin() || '1' !== gdbkbd_get_option( 'enabled', '1' ) ) {
			return;
		}

		$settings = wp_parse_args( get_option( 'gdbkbd_settings', array() ), gdbkbd_default_settings() );

		wp_enqueue_script(
			'gdbkbd-modal-js',
			GDBKBD_PLUGIN_URL . 'public/assets/js/gedebuk-blocker-detector-modal.js',
			array(),
			GDBKBD_VERSION,
			true
		);

		wp_localize_script(
			'gdbkbd-modal-js',
			'gdbkbdCfg',
			array(
				't'  => $settings['title'],
				'c'  => $settings['content'],
				'b'  => $settings['button_text'],
				'tc' => $settings['title_color'],
				'cc' => $settings['content_color'],
				'bb' => $settings['button_bg'],
				'btc'=> $settings['button_text_color'],
				'oc' => $settings['overlay_color'],
				'bx' => $settings['box_bg'],
				'bw' => $settings['box_width'],
				'ba' => $settings['button_action'],
				'ci' => '1' === $settings['show_credit']
					? GDBKBD_PLUGIN_URL . 'public/assets/img/icon-credit-gedebuk-blocker-detector.svg'
					: '',
			)
		);
	}
}
