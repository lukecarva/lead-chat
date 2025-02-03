<?php
/**
 * Bootstrap: liga os módulos ao WordPress.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Plugin {

	/** Roda no plugins_loaded. */
	public static function boot() {
		LeadChat_Installer::maybe_upgrade();

		load_plugin_textdomain( 'lead-chat', false, dirname( plugin_basename( LEADCHAT_FILE ) ) . '/languages' );

		( new LeadChat_Shortcode() )->register();
		( new LeadChat_Lead_Submission() )->register();

		if ( is_admin() ) {
			( new LeadChat_Admin() )->register();
		}
	}
}
