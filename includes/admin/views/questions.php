<?php
/**
 * Página do editor de perguntas.
 *
 * @package LeadChat
 *
 * @var LeadChat_Admin_Questions $this
 * @var array                    $questions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap leadchat-admin leadchat-qpage">
	<div class="leadchat-page-head">
		<div>
			<h1><?php esc_html_e( 'Perguntas', 'lead-chat' ); ?></h1>
			<p class="leadchat-lead"><?php esc_html_e( 'As perguntas aparecem nesta ordem. Clique numa pergunta para editar e arraste pela alça para reordenar.', 'lead-chat' ); ?></p>
		</div>
		<div class="leadchat-shortcode">
			<span><?php esc_html_e( 'Shortcode', 'lead-chat' ); ?></span>
			<code>[lead_chat]</code>
			<button type="button" class="leadchat-link-btn" data-copy="[lead_chat]"><?php esc_html_e( 'Copiar', 'lead-chat' ); ?></button>
		</div>
	</div>

	<?php $this->notice(); ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="leadchat-questions-form">
		<input type="hidden" name="action" value="<?php echo esc_attr( LeadChat_Admin_Questions::SAVE_ACTION ); ?>">
		<?php wp_nonce_field( LeadChat_Admin_Questions::SAVE_ACTION ); ?>

		<div class="leadchat-toolbar">
			<span class="leadchat-count"></span>
			<span>
				<button type="button" class="leadchat-link-btn" data-expand="1"><?php esc_html_e( 'Expandir tudo', 'lead-chat' ); ?></button>
				<button type="button" class="leadchat-link-btn" data-expand="0"><?php esc_html_e( 'Recolher tudo', 'lead-chat' ); ?></button>
				<button type="button" class="leadchat-link-btn leadchat-danger" data-clear-all><?php esc_html_e( 'Excluir todas', 'lead-chat' ); ?></button>
			</span>
		</div>

		<div id="leadchat-questions-list">
			<?php
			foreach ( $questions as $i => $q ) {
				$this->render_card( $i, $q );
			}
			?>
		</div>

		<p class="leadchat-empty" hidden><?php esc_html_e( 'Nenhuma pergunta ainda. Clique em “Adicionar pergunta” para começar.', 'lead-chat' ); ?></p>

		<button type="button" class="leadchat-add-q" id="leadchat-add-question">+ <?php esc_html_e( 'Adicionar pergunta', 'lead-chat' ); ?></button>

		<div class="leadchat-savebar">
			<span class="leadchat-dirty" hidden><?php esc_html_e( 'Alterações não salvas', 'lead-chat' ); ?></span>
			<button type="submit" class="button button-primary button-large"><?php esc_html_e( 'Salvar alterações', 'lead-chat' ); ?></button>
		</div>
	</form>

	<?php // Templates clonados pelo editor-actions.js p/ novos cards e opções. ?>
	<script type="text/template" id="leadchat-question-tpl">
		<?php
		$this->render_card(
			'__I__',
			array(
				'options' => array(
					array( 'label' => '', 'value' => '' ),
					array( 'label' => '', 'value' => '' ),
				),
			)
		);
		?>
	</script>
	<script type="text/template" id="leadchat-option-tpl">
		<?php $this->render_option( '__I__', '__J__', array() ); ?>
	</script>
</div>
