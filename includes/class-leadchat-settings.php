<?php
/**
 * Configurações: padrões, armazenamento e sanitização.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Settings {

	const OPTION = 'leadchat_settings';

	public static function defaults() {
		return array(
			'enabled'       => 1,
			'title'         => '', // Vazio: usa o nome do site.
			'subtitle'      => '', // Vazio: usa default_subtitle().
			'launcher'      => '💬',
			'avatar'        => '👋',
			'bubble_color'  => '#25d366',
			'accent_color'  => '#0effe4',
			'intro'         => 'Olá! 👋 Responda algumas perguntas rápidas para entendermos o que você precisa.',
			'final'         => 'Obrigado! Recebemos suas respostas e entraremos em contato em breve. 😊',
			'notify_emails' => get_option( 'admin_email' ),
			'ask_whatsapp'  => 1,
			'ask_email'     => 1,
			'consent_text'  => '',
		);
	}

	/** Configurações salvas, mescladas com os padrões. */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return array_merge( self::defaults(), $saved );
	}

	public static function save( $settings ) {
		update_option( self::OPTION, self::sanitize( $settings ) );
	}

	/** Sanitiza as configurações do formulário do admin. */
	public static function sanitize( $raw ) {
		$d = self::defaults();
		if ( ! is_array( $raw ) ) {
			return $d;
		}

		// Lead precisa de ao menos um contato: cai pro WhatsApp.
		$ask_whatsapp = empty( $raw['ask_whatsapp'] ) ? 0 : 1;
		$ask_email    = empty( $raw['ask_email'] ) ? 0 : 1;
		if ( ! $ask_whatsapp && ! $ask_email ) {
			$ask_whatsapp = 1;
		}

		return array(
			'enabled'       => empty( $raw['enabled'] ) ? 0 : 1,
			'title'         => isset( $raw['title'] ) ? mb_substr( sanitize_text_field( $raw['title'] ), 0, 60 ) : $d['title'],
			'subtitle'      => isset( $raw['subtitle'] ) ? mb_substr( sanitize_text_field( $raw['subtitle'] ), 0, 80 ) : $d['subtitle'],
			'launcher'      => self::sanitize_emoji( isset( $raw['launcher'] ) ? $raw['launcher'] : '', $d['launcher'] ),
			'avatar'        => self::sanitize_emoji( isset( $raw['avatar'] ) ? $raw['avatar'] : '', $d['avatar'] ),
			'bubble_color'  => self::sanitize_color( isset( $raw['bubble_color'] ) ? $raw['bubble_color'] : '', $d['bubble_color'] ),
			'accent_color'  => self::sanitize_color( isset( $raw['accent_color'] ) ? $raw['accent_color'] : '', $d['accent_color'] ),
			'intro'         => isset( $raw['intro'] ) ? sanitize_textarea_field( $raw['intro'] ) : $d['intro'],
			'final'         => isset( $raw['final'] ) ? sanitize_textarea_field( $raw['final'] ) : $d['final'],
			'notify_emails' => implode( ', ', self::sanitize_emails( isset( $raw['notify_emails'] ) ? $raw['notify_emails'] : '' ) ),
			'ask_whatsapp'  => $ask_whatsapp,
			'ask_email'     => $ask_email,
			'consent_text'  => isset( $raw['consent_text'] ) ? sanitize_text_field( $raw['consent_text'] ) : '',
		);
	}

	/** Nome no topo do chat: o configurado ou o nome do site. */
	public static function chat_title( $settings ) {
		if ( '' !== trim( (string) $settings['title'] ) ) {
			return $settings['title'];
		}
		return wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	}

	/** Subtítulo usado quando a opção está vazia. */
	public static function default_subtitle() {
		return __( 'Responda em poucos cliques', 'lead-chat' );
	}

	/** Linha abaixo do nome: a configurada ou o padrão. */
	public static function chat_subtitle( $settings ) {
		if ( '' !== trim( (string) $settings['subtitle'] ) ) {
			return $settings['subtitle'];
		}
		return self::default_subtitle();
	}

	/** Destinatários da notificação como lista. */
	public static function notify_emails( $settings ) {
		return array_filter( array_map( 'trim', explode( ',', (string) $settings['notify_emails'] ) ) );
	}

	/** E-mails válidos de uma lista separada por vírgula, ; ou espaço. */
	private static function sanitize_emails( $list ) {
		$emails = array();
		foreach ( preg_split( '/[,;\s]+/', (string) $list ) as $e ) {
			$e = sanitize_email( trim( $e ) );
			if ( $e && is_email( $e ) ) {
				$emails[] = $e;
			}
		}
		return $emails;
	}

	/** Cor hex ou o fallback. */
	private static function sanitize_color( $value, $fallback ) {
		$color = sanitize_hex_color( (string) $value );
		return $color ? $color : $fallback;
	}

	// Mantém um emoji; sequências ZWJ e tons de pele usam vários code points.
	private static function sanitize_emoji( $value, $fallback ) {
		$value = trim( sanitize_text_field( (string) $value ) );
		if ( '' === $value ) {
			return $fallback;
		}
		return mb_substr( $value, 0, 16 );
	}
}
