<?php
/**
 * Endpoint de envio de leads (admin-ajax): anti-spam, validação e gravação.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Lead_Submission {

	const NONCE        = 'leadchat_nonce';
	const ACTION       = 'leadchat_save_lead';
	const NONCE_ACTION = 'leadchat_refresh_nonce';

	// Honeypot: escondido de humanos, preenchido por bots.
	const HONEYPOT = 'leadchat_hp';

	// Envios bem-sucedidos por visitante dentro da janela (filtrável).
	const RATE_LIMIT  = 5;
	const RATE_WINDOW = 600; // 10 minutos.

	// Limites de tamanho: payload JSON inteiro e cada resposta/nome.
	const MAX_PAYLOAD = 20000;
	const MAX_ANSWER  = 500;
	const MAX_NAME    = 190;

	public function register() {
		foreach ( array( 'wp_ajax_', 'wp_ajax_nopriv_' ) as $prefix ) {
			add_action( $prefix . self::ACTION, array( $this, 'handle' ) );
			add_action( $prefix . self::NONCE_ACTION, array( $this, 'refresh_nonce' ) );
		}
	}

	// Nonce novo p/ páginas em cache cujo nonce embutido pode ter expirado.
	public function refresh_nonce() {
		wp_send_json_success( wp_create_nonce( self::NONCE ) );
	}

	public function handle() {
		if ( ! check_ajax_referer( self::NONCE, false, false ) ) {
			// frontend.js busca um nonce novo e tenta de novo.
			wp_send_json_error( array( 'code' => 'nonce' ), 403 );
		}

		if ( ! empty( $_POST[ self::HONEYPOT ] ) ) {
			wp_send_json_success( true ); // Finge sucesso e descarta em silêncio.
		}

		$rate_key = $this->rate_key();
		$hits     = (int) get_transient( $rate_key );
		if ( $hits >= $this->rate_limit() ) {
			wp_send_json_error( __( 'Muitas tentativas. Aguarde alguns minutos.', 'lead-chat' ), 429 );
		}

		$data     = $this->read_payload();
		$settings = LeadChat_Settings::get();

		$nome = isset( $data['nome'] ) && is_scalar( $data['nome'] ) ? self::limit( $data['nome'], self::MAX_NAME ) : '';
		if ( '' === $nome ) {
			wp_send_json_error( __( 'Informe seu nome.', 'lead-chat' ) );
		}

		// Só respostas das perguntas configuradas, na ordem delas.
		$lead    = array_merge( array( 'nome' => $nome ), $this->answers( $data ) );
		$contact = array();

		// Contato é controlado no servidor: só os campos habilitados entram.
		if ( ! empty( $settings['ask_whatsapp'] ) ) {
			$phone = LeadChat_Phone::digits( isset( $data['whatsapp'] ) && is_scalar( $data['whatsapp'] ) ? $data['whatsapp'] : '' );
			if ( ! LeadChat_Phone::is_valid( $phone ) ) {
				wp_send_json_error( __( 'Informe um WhatsApp válido, com DDD.', 'lead-chat' ) );
			}
			$lead['whatsapp'] = $phone;
			$contact[]        = $phone;
		}
		if ( ! empty( $settings['ask_email'] ) ) {
			$email = sanitize_email( isset( $data['email'] ) && is_scalar( $data['email'] ) ? $data['email'] : '' );
			if ( ! is_email( $email ) ) {
				wp_send_json_error( __( 'Informe um e-mail válido.', 'lead-chat' ) );
			}
			$lead['email'] = $email;
			$contact[]     = $email;
		}

		if ( ! LeadChat_Leads::insert( $nome, implode( ' · ', $contact ), $lead ) ) {
			wp_send_json_error( __( 'Erro ao salvar no banco.', 'lead-chat' ) );
		}

		// Só lead salvo conta: erro de digitação não trava o visitante.
		set_transient( $rate_key, $hits + 1, self::RATE_WINDOW );

		LeadChat_Notifier::new_lead( $lead, $settings );

		wp_send_json_success( true );
	}

	// Respostas cuja chave é o ID de uma pergunta choice/text atual; o resto é descartado.
	private function answers( $data ) {
		$out = array();
		foreach ( LeadChat_Questions::get() as $q ) {
			$id = isset( $q['id'] ) ? $q['id'] : '';
			if ( '' === $id || 'contact' === $q['type'] || in_array( $id, LeadChat_Leads::CONTACT_KEYS, true ) ) {
				continue;
			}
			// Descarta respostas de ramo não alcançado (payload forjado não grava o que o fluxo nunca mostrou).
			if ( ! LeadChat_Questions::condition_met( $q, $out ) ) {
				continue;
			}
			if ( isset( $data[ $id ] ) && is_scalar( $data[ $id ] ) && '' !== (string) $data[ $id ] ) {
				$out[ $id ] = self::limit( $data[ $id ], self::MAX_ANSWER );
			}
		}
		return $out;
	}

	// Chave do contador por visitante. O IP é hasheado com o salt do site, sem volta.
	private function rate_key() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		// Filtro leadchat_client_ip: atrás de proxy/CDN, retorne o IP real do visitante via header.
		$ip = (string) apply_filters( 'leadchat_client_ip', $ip );
		return 'leadchat_rl_' . substr( wp_hash( $ip ), 0, 32 );
	}

	private function rate_limit() {
		// Filtro leadchat_rate_limit: leads salvos por visitante a cada 10 min (padrão 5).
		return max( 1, (int) apply_filters( 'leadchat_rate_limit', self::RATE_LIMIT ) );
	}

	/** Respostas sanitizadas enviadas pelo frontend.js. */
	private function read_payload() {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON, sanitizado após decodificar.
		$raw = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		if ( ! is_string( $raw ) || '' === $raw ) {
			wp_send_json_error( __( 'Nenhum dado recebido.', 'lead-chat' ) );
		}
		if ( strlen( $raw ) > self::MAX_PAYLOAD ) {
			wp_send_json_error( __( 'Dados grandes demais.', 'lead-chat' ), 413 );
		}
		$data = json_decode( $raw, true );
		if ( ! is_array( $data ) ) {
			wp_send_json_error( __( 'Formato inválido.', 'lead-chat' ) );
		}

		// Só um nível: valores aninhados não são esperados e são descartados.
		$out = array();
		foreach ( $data as $k => $v ) {
			if ( is_scalar( $v ) ) {
				$out[ sanitize_key( $k ) ] = sanitize_text_field( (string) $v );
			}
		}
		return $out;
	}

	private static function limit( $value, $max ) {
		return trim( mb_substr( (string) $value, 0, $max ) );
	}
}
