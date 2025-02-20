<?php
/**
 * Página do admin: editor de perguntas.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Admin_Questions extends LeadChat_Admin_Page {

	const SLUG        = 'leadchat-questions';
	const SAVE_ACTION = 'leadchat_save_questions';

	public function title() {
		return __( 'Perguntas', 'lead-chat' );
	}

	public function register() {
		add_action( 'admin_post_' . self::SAVE_ACTION, array( $this, 'save' ) );
	}

	// Scripts do editor, na ordem de carga: cada parte depende das anteriores e
	// compartilha o namespace window.LeadChatEditor.
	public function enqueue() {
		$parts = array(
			'editor-core'    => array(),
			'editor-render'  => array( 'editor-core' ),
			'editor-actions' => array( 'editor-render' ),
			'editor-drag'    => array( 'editor-render' ),
			'editor'         => array( 'editor-actions', 'editor-drag' ),
		);
		foreach ( $parts as $part => $deps ) {
			$deps = array_map(
				function ( $dep ) {
					return 'leadchat-' . $dep;
				},
				$deps
			);
			LeadChat_Assets::script( 'leadchat-' . $part, 'assets/js/admin/' . $part . '.js', $deps );
		}
	}

	public function render() {
		if ( ! $this->can_view() ) {
			return;
		}
		$this->view( 'questions', array( 'questions' => LeadChat_Questions::get() ) );
	}

	// Um card de pergunta (resumo recolhido + corpo do editor). Também usado com
	// o placeholder __I__ no template que o editor-actions.js clona.
	public function render_card( $i, $q ) {
		$this->view(
			'question-card',
			array(
				'i'       => $i,
				'q'       => LeadChat_Questions::normalize( $q ),
				'name'    => 'q[' . $i . ']',
				'types'   => array(
					'choice'  => __( 'Botões de escolha', 'lead-chat' ),
					'text'    => __( 'Texto livre', 'lead-chat' ),
					'contact' => __( 'Formulário de contato', 'lead-chat' ),
				),
				'layouts' => array(
					'list' => __( 'Lista', 'lead-chat' ),
					'grid' => __( 'Grade (2 colunas)', 'lead-chat' ),
				),
			)
		);
	}

	// Uma linha de opção de resposta.
	public function render_option( $i, $j, $opt ) {
		$this->view(
			'option-row',
			array(
				'opt'  => wp_parse_args( (array) $opt, array( 'label' => '', 'value' => '' ) ),
				'name' => 'q[' . $i . '][options][' . $j . ']',
			)
		);
	}

	public function save() {
		$this->authorize( self::SAVE_ACTION );
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitizado por LeadChat_Questions::sanitize().
		LeadChat_Questions::save( isset( $_POST['q'] ) ? wp_unslash( $_POST['q'] ) : array() );
		$this->redirect( 'saved' );
	}
}
