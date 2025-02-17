<?php
/**
 * Notificação por e-mail de novo lead.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Notifier {

	public static function new_lead( $data, $settings ) {
		$to = LeadChat_Settings::notify_emails( $settings );
		if ( empty( $to ) ) {
			return;
		}

		$lines = array();
		foreach ( $data as $k => $v ) {
			$lines[] = LeadChat_Leads::field_label( $k ) . ': ' . LeadChat_Leads::value_text( $v );
		}

		/* translators: %s: nome do site. */
		$subject = sprintf( __( 'Novo lead em %s', 'lead-chat' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
		$body    = __( 'Chegou um novo lead pelo Lead Chat:', 'lead-chat' ) . "\n\n"
			. implode( "\n", $lines ) . "\n\n"
			. __( 'Enviado em:', 'lead-chat' ) . ' ' . wp_date( 'd/m/Y H:i' );

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		if ( ! empty( $data['email'] ) && is_email( $data['email'] ) ) {
			// Responder à notificação vai direto ao lead. wp_mail() divide o
			// Reply-To por vírgula, então o nome não pode adicionar endereços.
			$name      = trim( preg_replace( '/[\s,;"<>@]+/', ' ', (string) $data['nome'] ) );
			$headers[] = 'Reply-To: ' . ( '' !== $name ? '"' . $name . '" ' : '' ) . '<' . $data['email'] . '>';
		}

		wp_mail( $to, $subject, $body, $headers );
	}
}
