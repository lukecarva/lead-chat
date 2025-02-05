<?php
/**
 * Leads: tabela, consultas e helpers de dados.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Leads {

	const TABLE = 'leadchat_leads';

	// Chaves que identificam o lead, não respostas de pergunta.
	const CONTACT_KEYS = array( 'nome', 'whatsapp', 'email', 'contato' );

	/** Nome da tabela com prefixo. */
	public static function table() {
		global $wpdb;
		return $wpdb->prefix . self::TABLE;
	}

	/** SQL para o dbDelta. */
	public static function schema() {
		global $wpdb;
		$table           = self::table();
		$charset_collate = $wpdb->get_charset_collate();

		return "CREATE TABLE $table (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			nome VARCHAR(190) NULL,
			contato VARCHAR(190) NULL,
			dados LONGTEXT NULL,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY created_at (created_at)
		) $charset_collate;";
	}

	/* phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared */

	public static function insert( $nome, $contato, $data ) {
		global $wpdb;
		return (bool) $wpdb->insert(
			self::table(),
			array(
				// nome/contato são VARCHAR(190); o valor completo fica em dados.
				'nome'       => mb_substr( (string) $nome, 0, 190 ),
				'contato'    => mb_substr( (string) $contato, 0, 190 ),
				'dados'      => wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
				'created_at' => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%s' )
		);
	}

	public static function count() {
		global $wpdb;
		return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . self::table() );
	}

	/** Página de leads, mais recentes primeiro. */
	public static function page( $limit, $offset ) {
		global $wpdb;
		return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . self::table() . ' ORDER BY id DESC LIMIT %d OFFSET %d', $limit, $offset ) );
	}

	/** Todos os leads, mais recentes primeiro. */
	public static function all() {
		global $wpdb;
		return $wpdb->get_results( 'SELECT * FROM ' . self::table() . ' ORDER BY id DESC' );
	}

	public static function find( $id ) {
		global $wpdb;
		return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . self::table() . ' WHERE id = %d', $id ) );
	}

	public static function delete( $id ) {
		global $wpdb;
		$wpdb->delete( self::table(), array( 'id' => $id ), array( '%d' ) );
	}

	/* phpcs:enable */

	/** Respostas decodificadas do lead. */
	public static function data( $row ) {
		$data = json_decode( (string) $row->dados, true );
		return is_array( $data ) ? $data : array();
	}

	/** Só as respostas das perguntas (sem nome e contato). */
	public static function answers( $data ) {
		return array_diff_key( $data, array_flip( self::CONTACT_KEYS ) );
	}

	// WhatsApp e e-mail do lead, com fallback para leads antigos (um só "contato").
	public static function contact( $row ) {
		$data    = self::data( $row );
		$contato = (string) $row->contato;
		$out     = array(
			'whatsapp' => isset( $data['whatsapp'] ) ? (string) $data['whatsapp'] : '',
			'email'    => isset( $data['email'] ) ? (string) $data['email'] : '',
		);
		if ( '' === $out['whatsapp'] && '' === $out['email'] && '' !== $contato ) {
			if ( is_email( $contato ) ) {
				$out['email'] = $contato;
			} else {
				$out['whatsapp'] = LeadChat_Phone::digits( $contato );
			}
		}
		return $out;
	}

	/** Rótulo legível de uma chave de dado. */
	public static function field_label( $key ) {
		$fixed = array(
			'nome'     => __( 'Nome', 'lead-chat' ),
			'whatsapp' => __( 'WhatsApp', 'lead-chat' ),
			'email'    => __( 'E-mail', 'lead-chat' ),
			'contato'  => __( 'Contato', 'lead-chat' ),
		);
		if ( isset( $fixed[ $key ] ) ) {
			return $fixed[ $key ];
		}
		return ucfirst( str_replace( '_', ' ', $key ) );
	}

	/** Resposta como texto. */
	public static function value_text( $value ) {
		return is_array( $value ) ? implode( ', ', $value ) : (string) $value;
	}
}
