<?php
/**
 * Base das páginas do admin: permissões, redirects, avisos e views.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class LeadChat_Admin_Page {

	// Slug da página (?page=…); cada página define o seu.
	const SLUG = '';

	/** Título do menu e da página. */
	abstract public function title();

	/** Imprime a página. */
	abstract public function render();

	/** Registra handlers de formulário (admin-post.php). */
	public function register() {}

	/** Assets da página, além do admin.css. */
	public function enqueue() {}

	public function slug() {
		return static::SLUG;
	}

	public function url( $args = array() ) {
		return add_query_arg( array_merge( array( 'page' => static::SLUG ), $args ), admin_url( 'admin.php' ) );
	}

	// Renderiza um template de includes/admin/views/. Dentro dele, $this é esta
	// página e as chaves de $vars viram variáveis locais. Os parâmetros levam
	// prefixo p/ não colidir com variáveis da view (ex.: $name).
	protected function view( $leadchat_view, $leadchat_vars = array() ) {
		extract( $leadchat_vars, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract
		include LEADCHAT_DIR . 'includes/admin/views/' . $leadchat_view . '.php';
	}

	protected function can_view() {
		return current_user_can( LeadChat_Admin::CAP );
	}

	/** Barra quem não pode gerir o plugin ou com nonce inválido. */
	protected function authorize( $nonce_action ) {
		if ( ! $this->can_view() ) {
			wp_die( esc_html__( 'Permissão negada.', 'lead-chat' ) );
		}
		check_admin_referer( $nonce_action );
	}

	/** Volta a esta página com um aviso (ver notice()). */
	protected function redirect( $msg ) {
		wp_safe_redirect( $this->url( array( 'leadchat_msg' => $msg ) ) );
		exit;
	}

	/** Aviso de sucesso após um redirect. */
	protected function notice() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- só exibição.
		$msg = isset( $_GET['leadchat_msg'] ) ? sanitize_key( $_GET['leadchat_msg'] ) : '';
		$map = array(
			'saved'   => __( 'Salvo com sucesso.', 'lead-chat' ),
			'deleted' => __( 'Lead excluído.', 'lead-chat' ),
		);
		if ( isset( $map[ $msg ] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $map[ $msg ] ) . '</p></div>';
		}
	}
}
