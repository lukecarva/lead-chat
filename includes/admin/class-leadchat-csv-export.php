<?php
/**
 * Exportação CSV dos leads: uma coluna por chave de resposta usada.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Csv_Export {

	const FIXED_COLUMNS = array( 'id', 'data', 'nome', 'whatsapp', 'email' );

	/** Envia o arquivo CSV e encerra. */
	public static function download( $rows ) {
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=lead-chat-leads-' . gmdate( 'Y-m-d' ) . '.csv' );

		// phpcs:disable WordPress.WP.AlternativeFunctions -- streaming p/ php://output.
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // BOM UTF-8 para o Excel.
		foreach ( self::lines( $rows ) as $line ) {
			fputcsv( $out, $line, ',', '"', '' ); // Sem escape char: aspas do RFC 4180.
		}
		fclose( $out );
		// phpcs:enable
		exit;
	}

	/** Linha de cabeçalho seguida de uma linha por lead. */
	public static function lines( $rows ) {
		$keys  = self::answer_keys( $rows );
		$lines = array( array_merge( self::FIXED_COLUMNS, $keys ) );

		foreach ( $rows as $row ) {
			$data    = LeadChat_Leads::data( $row );
			$contact = LeadChat_Leads::contact( $row );
			$line    = array( $row->id, $row->created_at, $row->nome, $contact['whatsapp'], $contact['email'] );
			foreach ( $keys as $k ) {
				$line[] = isset( $data[ $k ] ) ? LeadChat_Leads::value_text( $data[ $k ] ) : '';
			}
			$lines[] = array_map( array( __CLASS__, 'cell' ), $line );
		}
		return $lines;
	}

	// Neutraliza fórmulas de planilha. O visitante controla esses valores e o
	// Excel/Sheets executam células iniciadas por = + - @ (CSV injection); por
	// isso essas células ganham um apóstrofo na frente.
	public static function cell( $value ) {
		$value = (string) $value;
		if ( '' !== $value && false !== strpos( "=+-@\t\r", $value[0] ) ) {
			return "'" . $value;
		}
		return $value;
	}

	// Todas as chaves de resposta usadas nos leads, na ordem de primeira aparição.
	private static function answer_keys( $rows ) {
		$keys = array();
		foreach ( $rows as $row ) {
			foreach ( array_keys( LeadChat_Leads::answers( LeadChat_Leads::data( $row ) ) ) as $k ) {
				$keys[ $k ] = true;
			}
		}
		return array_keys( $keys );
	}
}
