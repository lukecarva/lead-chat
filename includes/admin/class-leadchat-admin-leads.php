<?php
/**
 * Página do admin: lista de leads, detalhe, exclusão e exportação CSV.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Admin_Leads extends LeadChat_Admin_Page {

	const SLUG          = 'leadchat-leads';
	const DELETE_ACTION = 'leadchat_delete_lead';
	const EXPORT_ACTION = 'leadchat_export_csv';
	const PER_PAGE      = 50;

	public function title() {
		return __( 'Leads', 'lead-chat' );
	}

	public function register() {
		add_action( 'admin_post_' . self::DELETE_ACTION, array( $this, 'delete' ) );
		add_action( 'admin_post_' . self::EXPORT_ACTION, array( $this, 'export' ) );
	}

	public function render() {
		if ( ! $this->can_view() ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- navegação só-leitura.
		$id   = isset( $_GET['lead'] ) ? absint( $_GET['lead'] ) : 0;
		$page = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		// phpcs:enable

		if ( $id ) {
			$this->render_detail( $id );
			return;
		}

		$total = LeadChat_Leads::count();
		$this->view(
			'leads',
			array(
				'rows'       => LeadChat_Leads::page( self::PER_PAGE, ( $page - 1 ) * self::PER_PAGE ),
				'total'      => $total,
				'page'       => $page,
				'pages'      => (int) ceil( $total / self::PER_PAGE ),
				'export_url' => wp_nonce_url( admin_url( 'admin-post.php?action=' . self::EXPORT_ACTION ), self::EXPORT_ACTION ),
			)
		);
	}

	private function render_detail( $id ) {
		$row = LeadChat_Leads::find( $id );
		if ( ! $row ) {
			echo '<div class="wrap"><p>' . esc_html__( 'Lead não encontrado.', 'lead-chat' ) . '</p></div>';
			return;
		}
		$this->view(
			'lead-detail',
			array(
				'row'     => $row,
				'contact' => LeadChat_Leads::contact( $row ),
				'answers' => LeadChat_Leads::answers( LeadChat_Leads::data( $row ) ),
			)
		);
	}

	/** Link de exclusão com nonce. */
	public function delete_url( $id ) {
		return wp_nonce_url( admin_url( 'admin-post.php?action=' . self::DELETE_ACTION . '&lead=' . absint( $id ) ), self::DELETE_ACTION . '_' . absint( $id ) );
	}

	public function delete() {
		$id = isset( $_GET['lead'] ) ? absint( $_GET['lead'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- verificado em authorize().
		$this->authorize( self::DELETE_ACTION . '_' . $id );
		if ( $id ) {
			LeadChat_Leads::delete( $id );
		}
		$this->redirect( 'deleted' );
	}

	public function export() {
		$this->authorize( self::EXPORT_ACTION );
		LeadChat_Csv_Export::download( LeadChat_Leads::all() );
	}

	// Imprime o WhatsApp como link que abre a conversa.
	public function whatsapp_link( $digits ) {
		if ( '' === (string) $digits ) {
			echo '&mdash;';
			return;
		}
		printf(
			'<a href="%s" target="_blank" rel="noopener">%s</a>',
			esc_url( LeadChat_Phone::whatsapp_url( $digits ) ),
			esc_html( LeadChat_Phone::format( $digits ) )
		);
	}

	// Imprime o e-mail como link mailto.
	public function email_link( $email ) {
		if ( '' === (string) $email ) {
			echo '&mdash;';
			return;
		}
		printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
	}
}
