<?php
/**
 * Halaman pengaturan admin.
 *
 * @package Gedebuk-Blocker-Detector
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<div class="wrap gdbkbd-wrap">
		<h1><img src="<?php echo esc_url( GDBKBD_PLUGIN_URL . 'admin/assets/img/icon-page-gedebuk-blocker-detector.svg' ); ?>" alt="" width="32" height="32" style="vertical-align: middle;" /><span><?php esc_html_e( 'Gedebuk Blocker Detector', 'gedebuk-blocker-detector' ); ?></span><span class="gdbkbd-tagline"><?php esc_html_e( 'Ad Blocker Detection & Warning', 'gedebuk-blocker-detector' ); ?></span></h1>

		<div class="gdbkbd-notice" id="gdbkbd-notice" hidden></div>

		<div class="gdbkbd-layout">
			<form method="post" action="options.php" class="gdbkbd-form">
				<?php settings_fields( 'gdbkbd_settings_group' ); ?>
				<?php wp_nonce_field( 'gdbkbd_ajax_save', 'gdbkbd_ajax_nonce' ); ?>

				<div class="gdbkbd-card">
					<h2><?php esc_html_e( 'Content', 'gedebuk-blocker-detector' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="gdbkbd-title"><?php esc_html_e( 'Warning Title', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<input type="text" id="gdbkbd-title" name="gdbkbd_settings[title]" class="regular-text" value="<?php echo esc_attr( $settings['title'] ); ?>" data-preview="title" />
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-content"><?php esc_html_e( 'Warning Content', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<textarea id="gdbkbd-content" name="gdbkbd_settings[content]" class="large-text" rows="4" data-preview="content"><?php echo esc_textarea( $settings['content'] ); ?></textarea>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-button-text"><?php esc_html_e( 'Button Text', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<input type="text" id="gdbkbd-button-text" name="gdbkbd_settings[button_text]" class="regular-text" value="<?php echo esc_attr( $settings['button_text'] ); ?>" data-preview="button-text" />
							</td>
						</tr>
					</table>
				</div>

				<div class="gdbkbd-card">
					<h2><?php esc_html_e( 'Colors', 'gedebuk-blocker-detector' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="gdbkbd-title-color"><?php esc_html_e( 'Title Color', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<div class="gdbkbd-color-field">
									<input type="text" id="gdbkbd-title-color" name="gdbkbd_settings[title_color]" class="gdbkbd-color-input" value="<?php echo esc_attr( $settings['title_color'] ); ?>" data-preview="title-color" />
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-content-color"><?php esc_html_e( 'Content Color', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<div class="gdbkbd-color-field">
									<input type="text" id="gdbkbd-content-color" name="gdbkbd_settings[content_color]" class="gdbkbd-color-input" value="<?php echo esc_attr( $settings['content_color'] ); ?>" data-preview="content-color" />
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-button-text-color"><?php esc_html_e( 'Button Text Color', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<div class="gdbkbd-color-field">
									<input type="text" id="gdbkbd-button-text-color" name="gdbkbd_settings[button_text_color]" class="gdbkbd-color-input" value="<?php echo esc_attr( $settings['button_text_color'] ); ?>" data-preview="button-text-color" />
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-button-bg"><?php esc_html_e( 'Button Background', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<div class="gdbkbd-color-field">
									<input type="text" id="gdbkbd-button-bg" name="gdbkbd_settings[button_bg]" class="gdbkbd-color-input" value="<?php echo esc_attr( $settings['button_bg'] ); ?>" data-preview="button-bg" />
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-box-bg"><?php esc_html_e( 'Box Background', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<div class="gdbkbd-color-field">
									<input type="text" id="gdbkbd-box-bg" name="gdbkbd_settings[box_bg]" class="gdbkbd-color-input" value="<?php echo esc_attr( $settings['box_bg'] ); ?>" data-preview="box-bg" />
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-overlay-color"><?php esc_html_e( 'Overlay Color', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<div class="gdbkbd-color-field">
									<input type="text" id="gdbkbd-overlay-color" name="gdbkbd_settings[overlay_color]" class="gdbkbd-color-input" value="<?php echo esc_attr( $settings['overlay_color'] ); ?>" placeholder="rgba(11,11,20,0.85)" data-preview="overlay-color" />
								</div>
							</td>
						</tr>
					</table>
				</div>

				<div class="gdbkbd-card">
					<h2><?php esc_html_e( 'Layout', 'gedebuk-blocker-detector' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="gdbkbd-box-width"><?php esc_html_e( 'Box Width', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<input type="number" id="gdbkbd-box-width" name="gdbkbd_settings[box_width]" min="280" max="900" step="10" value="<?php echo esc_attr( $settings['box_width'] ); ?>" data-preview="box-width" />
								<span class="description">px (280 - 900)</span>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="gdbkbd-button-action"><?php esc_html_e( 'Button Action', 'gedebuk-blocker-detector' ); ?></label>
							</th>
							<td>
								<div class="gdbkbd-radio-group">
									<label class="gdbkbd-radio">
										<input type="radio" name="gdbkbd_settings[button_action]" value="close" <?php checked( $settings['button_action'], 'close' ); ?> />
										<span><?php esc_html_e( 'Close Modal', 'gedebuk-blocker-detector' ); ?></span>
									</label>
									<label class="gdbkbd-radio">
										<input type="radio" name="gdbkbd_settings[button_action]" value="refresh" <?php checked( $settings['button_action'], 'refresh' ); ?> />
										<span><?php esc_html_e( 'Refresh Page', 'gedebuk-blocker-detector' ); ?></span>
									</label>
								</div>
								<p class="description"><?php esc_html_e( 'What happens when the visitor clicks the button.', 'gedebuk-blocker-detector' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="gdbkbd-card">
					<h2><?php esc_html_e( 'Status', 'gedebuk-blocker-detector' ); ?></h2>
					<label class="gdbkbd-toggle">
						<input type="hidden" name="gdbkbd_settings[enabled]" value="0" />
						<input type="checkbox" name="gdbkbd_settings[enabled]" value="1" <?php checked( $settings['enabled'], '1' ); ?> />
						<span class="gdbkbd-check" aria-hidden="true"></span>
						<span><?php esc_html_e( 'Enable Blocker Detector modal on frontend', 'gedebuk-blocker-detector' ); ?></span>
					</label>
					<label class="gdbkbd-toggle">
						<input type="hidden" name="gdbkbd_settings[show_credit]" value="0" />
						<input type="checkbox" name="gdbkbd_settings[show_credit]" value="1" <?php checked( $settings['show_credit'], '1' ); ?> />
						<span class="gdbkbd-check" aria-hidden="true"></span>
						<span><?php esc_html_e( 'Show credit icon on frontend', 'gedebuk-blocker-detector' ); ?></span>
					</label>
				</div>

				<div class="gdbkbd-form-actions">
					<?php submit_button( __( 'Save Settings', 'gedebuk-blocker-detector' ), 'primary', 'gdbkbd-save-settings', false ); ?>
				</div>

			</form>

			<div class="gdbkbd-preview">
				<h2><?php esc_html_e( 'Live Preview', 'gedebuk-blocker-detector' ); ?></h2>
				<div class="gdbkbd-preview-stage" id="gdbkbd-preview-stage">
					<div class="gdbkbd-overlay" id="gdbkbd-preview-modal">
						<div class="gdbkbd-box">
							<h3 class="gdbkbd-title" data-preview-target="title"><?php echo esc_html( $settings['title'] ); ?></h3>
							<p class="gdbkbd-content" data-preview-target="content"><?php echo esc_html( $settings['content'] ); ?></p>
							<button type="button" class="gdbkbd-button" data-preview-target="button-text"><?php echo esc_html( $settings['button_text'] ); ?></button>
						</div>
					</div>
				</div>

				<button type="button" id="gdbkbd-donate-btn" class="gdbkbd-donate">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 26H7c-.8 0-1.6-.4-2.1-1s-.7-1.4-.5-2.2L8.7 4C9 2.8 10 2 11.3 2h8.6c2.3 0 4.4 1 5.9 2.8 1.4 1.8 2 4.1 1.5 6.4-.8 4-4.4 6.8-8.5 6.8h-3.2c-.5 0-1 .4-1.1.9L13 25.2c-.1.5-.5.8-1 .8"/><path fill="currentColor" d="M12 26H7c-.8 0-1.6-.4-2.1-1s-.7-1.4-.5-2.2L8.7 4C9 2.8 10 2 11.3 2h8.6c2.3 0 4.4 1 5.9 2.8 1.4 1.8 2 4.1 1.5 6.4-.8 4-4.4 6.8-8.5 6.8h-3.2c-.5 0-1 .4-1.1.9L13 25.2c-.1.5-.5.8-1 .8"/><path fill="currentColor" d="M29.3 11.3v.3c-1 4.9-5.4 8.4-10.4 8.4h-2.5L15 25.7c-.4 1.4-1.6 2.3-3 2.3h-2c.1.4.2.7.5 1 .5.6 1.2.9 2 .9H17c.5 0 .9-.3 1-.7l1.4-5.5c.1-.4.5-.6.9-.6h2.9c3.7 0 7-2.5 7.7-6 .4-2.1-.2-4.3-1.6-5.8"/></svg>
					<?php esc_html_e( 'Support Us via PayPal', 'gedebuk-blocker-detector' ); ?>
				</button>
			</div>
		</div>
	</div>
