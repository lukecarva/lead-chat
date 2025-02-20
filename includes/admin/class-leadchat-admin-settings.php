<?php
/**
 * Página do admin: configurações.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Admin_Settings extends LeadChat_Admin_Page {

	const SLUG        = 'leadchat-settings';
	const SAVE_ACTION = 'leadchat_save_settings';

	public function title() {
		return __( 'Configurações', 'lead-chat' );
	}

	public function register() {
		add_action( 'admin_post_' . self::SAVE_ACTION, array( $this, 'save' ) );
	}

	// Seletor de emoji (emoji-mart, MIT). O arquivo de dados carrega sob demanda.
	public function enqueue() {
		$data = 'assets/vendor/emoji-mart-data/native.json';

		wp_enqueue_script( 'leadchat-emoji-mart', LeadChat_Assets::url( 'assets/vendor/emoji-mart/browser.js' ), array(), '5.6.0', true );
		LeadChat_Assets::script( 'leadchat-admin-emoji', 'assets/js/admin/emoji-field.js', array( 'leadchat-emoji-mart' ) );
		wp_localize_script(
			'leadchat-admin-emoji',
			'LEADCHAT_EMOJI',
			array(
				'data'    => add_query_arg( 'ver', LeadChat_Assets::version( $data ), LeadChat_Assets::url( $data ) ),
				'i18n'    => LeadChat_Assets::url( 'assets/vendor/emoji-mart-data/i18n/pt.json' ),
				'loading' => __( 'Carregando emojis…', 'lead-chat' ),
				'failed'  => __( 'Não foi possível carregar os emojis.', 'lead-chat' ),
			)
		);
	}

	public function render() {
		if ( ! $this->can_view() ) {
			return;
		}
		$this->view( 'settings', array( 's' => LeadChat_Settings::get() ) );
	}

	// Campo do seletor de emoji: input oculto + botão com preview (ver assets/js/admin/emoji-field.js).
	public function emoji_field( $key, $value ) {
		$this->view(
			'emoji-field',
			array(
				'key'   => $key,
				'value' => $value,
			)
		);
	}

	public function save() {
		$this->authorize( self::SAVE_ACTION );
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitizado por LeadChat_Settings::sanitize().
		LeadChat_Settings::save( isset( $_POST['s'] ) ? wp_unslash( $_POST['s'] ) : array() );
		$this->redirect( 'saved' );
	}
}
