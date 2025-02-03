<?php
/**
 * Instalação: cria a tabela de leads e semeia as opções padrão.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Installer {

	const VERSION_OPTION = 'leadchat_db_version';

	/** Roda uma vez por versão do plugin (ativação e futuras atualizações). */
	public static function maybe_upgrade() {
		if ( get_option( self::VERSION_OPTION ) === LEADCHAT_VERSION ) {
			return;
		}
		self::install();
		update_option( self::VERSION_OPTION, LEADCHAT_VERSION );
	}

	/** Cria/atualiza a tabela de leads e semeia as options padrão. */
	public static function install() {
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( LeadChat_Leads::schema() );

		if ( false === get_option( LeadChat_Settings::OPTION, false ) ) {
			add_option( LeadChat_Settings::OPTION, LeadChat_Settings::defaults() );
		}
		if ( false === get_option( LeadChat_Questions::OPTION, false ) ) {
			add_option( LeadChat_Questions::OPTION, LeadChat_Questions::defaults() );
		}
	}
}
