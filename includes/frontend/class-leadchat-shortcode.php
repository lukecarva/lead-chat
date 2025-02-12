<?php
/**
 * Widget do front-end: shortcode, assets e dados passados ao frontend.js.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Shortcode {

	// Shortcode do widget.
	const TAGS = array( 'lead_chat' );

	const HANDLE = 'leadchat';

	// Widget já impresso nesta requisição.
	private $rendered = false;

	public function register() {
		foreach ( self::TAGS as $tag ) {
			add_shortcode( $tag, array( $this, 'render' ) );
		}
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue' ) );
	}

	// Enfileira na fase de enqueue nas páginas com o shortcode (localize dentro do shortcode falha em temas de bloco).
	public function maybe_enqueue() {
		if ( $this->should_show() ) {
			$this->enqueue();
		}
	}

	/** Saída do shortcode: só o nó raiz; o frontend.js monta a UI. */
	public function render() {
		$settings = LeadChat_Settings::get();
		if ( empty( $settings['enabled'] ) || $this->rendered ) {
			return ''; // Desativado, ou só uma instância por página.
		}
		$this->rendered = true;

		// Fallback: o shortcode rodou onde has_shortcode() não enxerga (widget,
		// template part), então os assets ainda não foram enfileirados.
		if ( ! wp_script_is( self::HANDLE, 'enqueued' ) && ! wp_script_is( self::HANDLE, 'done' ) ) {
			$this->enqueue();
		}

		return '<div id="leadchat-root"></div>';
	}

	private function should_show() {
		$settings = LeadChat_Settings::get();
		if ( empty( $settings['enabled'] ) ) {
			return false;
		}
		if ( is_singular() ) {
			$post = get_post();
			if ( $post ) {
				foreach ( self::TAGS as $tag ) {
					if ( has_shortcode( $post->post_content, $tag ) ) {
						return true;
					}
				}
			}
		}
		// Força o carregamento onde has_shortcode() não enxerga (widget/template part).
		return (bool) apply_filters( 'leadchat_force_enqueue', false );
	}

	private function enqueue() {
		LeadChat_Assets::style( self::HANDLE, 'assets/css/frontend.css' );
		LeadChat_Assets::script( self::HANDLE, 'assets/js/frontend.js' );
		wp_localize_script( self::HANDLE, 'LEADCHAT_DATA', $this->script_data() );
	}

	private function script_data() {
		$settings = LeadChat_Settings::get();

		return array(
			'ajax'         => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( LeadChat_Lead_Submission::NONCE ),
			'action'       => LeadChat_Lead_Submission::ACTION,
			'nonce_action' => LeadChat_Lead_Submission::NONCE_ACTION,
			'settings'     => array(
				'title'        => LeadChat_Settings::chat_title( $settings ),
				'subtitle'     => LeadChat_Settings::chat_subtitle( $settings ),
				'launcher'     => $settings['launcher'],
				'avatar'       => $settings['avatar'],
				'bubble_color' => $settings['bubble_color'],
				'accent_color' => $settings['accent_color'],
				'intro'        => $settings['intro'],
				'final'        => $settings['final'],
				'ask_whatsapp' => (int) $settings['ask_whatsapp'],
				'ask_email'    => (int) $settings['ask_email'],
				'consent_text' => $settings['consent_text'],
			),
			'questions'    => LeadChat_Questions::get(),
			'i18n'         => array(
				'open'          => __( 'Abrir conversa', 'lead-chat' ),
				'type_here'     => __( 'Digite sua resposta…', 'lead-chat' ),
				'back'          => __( 'Voltar', 'lead-chat' ),
				'name'          => __( 'Seu nome', 'lead-chat' ),
				'name_required' => __( 'Informe seu nome.', 'lead-chat' ),
				'contact_title' => __( 'Para finalizarmos, deixe seu contato 👇', 'lead-chat' ),
				'whatsapp'      => __( 'WhatsApp', 'lead-chat' ),
				'whatsapp_ph'   => __( '(11) 91234-5678', 'lead-chat' ),
				'email'         => __( 'E-mail', 'lead-chat' ),
				'email_ph'      => __( 'seu@email.com', 'lead-chat' ),
				'bad_phone'     => __( 'Informe um WhatsApp válido, com DDD.', 'lead-chat' ),
				'bad_email'     => __( 'Informe um e-mail válido.', 'lead-chat' ),
				'send'          => __( 'Enviar', 'lead-chat' ),
				'close'         => __( 'Fechar', 'lead-chat' ),
				'error'         => __( 'Falha ao enviar. Tente novamente.', 'lead-chat' ),
				'conn_error'    => __( 'Falha de conexão. Tente novamente.', 'lead-chat' ),
			),
		);
	}
}
