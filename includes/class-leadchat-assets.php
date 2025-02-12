<?php
/**
 * Assets: enfileira arquivos do plugin com versão anti-cache.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Assets {

	public static function url( $path ) {
		return LEADCHAT_URL . $path;
	}

	/** Versão do plugin + mtime do arquivo, pra edição chegar ao navegador. */
	public static function version( $path ) {
		$file = LEADCHAT_DIR . $path;
		return LEADCHAT_VERSION . ( is_readable( $file ) ? '.' . filemtime( $file ) : '' );
	}

	public static function style( $handle, $path, $deps = array() ) {
		wp_enqueue_style( $handle, self::url( $path ), $deps, self::version( $path ) );
	}

	/** Enfileira no rodapé. */
	public static function script( $handle, $path, $deps = array() ) {
		wp_enqueue_script( $handle, self::url( $path ), $deps, self::version( $path ), true );
	}
}
