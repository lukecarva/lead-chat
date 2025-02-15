<?php
/**
 * Telefone: validação, formatação e link do WhatsApp.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Phone {

	/** Só os dígitos. */
	public static function digits( $phone ) {
		return preg_replace( '/\D+/', '', (string) $phone );
	}

	/** DDD + número (10–11 dígitos) ou internacional (até 15, E.164). */
	public static function is_valid( $digits ) {
		$len = strlen( (string) $digits );
		return $len >= 10 && $len <= 15;
	}

	/** Formata para exibição: (11) 91234-5678. */
	public static function format( $digits ) {
		$d = self::digits( $digits );
		if ( 11 === strlen( $d ) ) {
			return sprintf( '(%s) %s-%s', substr( $d, 0, 2 ), substr( $d, 2, 5 ), substr( $d, 7 ) );
		}
		if ( 10 === strlen( $d ) ) {
			return sprintf( '(%s) %s-%s', substr( $d, 0, 2 ), substr( $d, 2, 4 ), substr( $d, 6 ) );
		}
		return $d;
	}

	/** Link wa.me (assume +55 quando não há código do país). */
	public static function whatsapp_url( $digits ) {
		$d = self::digits( $digits );
		if ( strlen( $d ) <= 11 ) {
			$d = '55' . $d;
		}
		return 'https://wa.me/' . $d;
	}
}
