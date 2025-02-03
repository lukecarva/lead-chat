<?php
/**
 * Limpeza ao desinstalar o Lead Chat.
 *
 * Roda só quando o plugin é excluído pelo admin do WordPress.
 *
 * @package LeadChat
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Opções do plugin.
foreach ( array( 'leadchat_questions', 'leadchat_settings', 'leadchat_db_version' ) as $leadchat_option ) {
	delete_option( $leadchat_option );
}

// Tabela de leads. Remova este bloco p/ manter os leads após excluir.
global $wpdb;
$leadchat_table = $wpdb->prefix . 'leadchat_leads';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
$wpdb->query( "DROP TABLE IF EXISTS {$leadchat_table}" );
