<?php
/**
 * Autoload: LeadChat_Admin_Leads → class-leadchat-admin-leads.php.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Autoloader {

	// Pastas procuradas, a partir da raiz do plugin.
	const DIRS = array( 'includes/', 'includes/frontend/', 'includes/admin/' );

	public static function register() {
		spl_autoload_register( array( __CLASS__, 'load' ) );
	}

	public static function load( $class ) {
		if ( 0 !== strpos( $class, 'LeadChat_' ) ) {
			return;
		}
		$file = 'class-' . strtolower( str_replace( '_', '-', $class ) ) . '.php';
		foreach ( self::DIRS as $dir ) {
			$path = LEADCHAT_DIR . $dir . $file;
			if ( is_readable( $path ) ) {
				require_once $path;
				return;
			}
		}
	}
}
