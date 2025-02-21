<?php
/**
 * Um card de pergunta: resumo recolhido + corpo do editor.
 *
 * @package LeadChat
 *
 * @var LeadChat_Admin_Questions $this
 * @var int|string               $i       Índice (ou __I__ no template).
 * @var array                    $q       Pergunta normalizada.
 * @var string                   $name    Prefixo do name do campo, q[i].
 * @var array                    $types   Tipo => rótulo.
 * @var array                    $layouts Layout => rótulo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cond = $q['condition'];
?>
<div class="leadchat-q" data-card data-type="<?php echo esc_attr( $q['type'] ); ?>">
	<div class="leadchat-q-head">
		<span class="leadchat-q-handle" title="<?php esc_attr_e( 'Arraste para reordenar', 'lead-chat' ); ?>" aria-hidden="true">
			<svg width="12" height="18" viewBox="0 0 12 18" fill="currentColor"><circle cx="3" cy="3" r="1.6"/><circle cx="9" cy="3" r="1.6"/><circle cx="3" cy="9" r="1.6"/><circle cx="9" cy="9" r="1.6"/><circle cx="3" cy="15" r="1.6"/><circle cx="9" cy="15" r="1.6"/></svg>
		</span>
		<span class="leadchat-q-num"></span>
		<button type="button" class="leadchat-q-toggle" aria-expanded="false">
			<span class="leadchat-q-title"><?php echo esc_html( $q['question'] ); ?></span>
			<span class="leadchat-q-meta"></span>
		</button>
		<span class="leadchat-q-chevron" aria-hidden="true"></span>
	</div>

	<div class="leadchat-q-body" hidden>
		<div class="leadchat-field">
			<label class="leadchat-label"><?php esc_html_e( 'Pergunta', 'lead-chat' ); ?></label>
			<input type="text" class="leadchat-input leadchat-input-lg" data-field="question" name="<?php echo esc_attr( $name ); ?>[question]" value="<?php echo esc_attr( $q['question'] ); ?>" placeholder="<?php esc_attr_e( 'Ex.: Para onde você sonha em viajar?', 'lead-chat' ); ?>">
		</div>

		<div class="leadchat-field">
			<span class="leadchat-label"><?php esc_html_e( 'Tipo de resposta', 'lead-chat' ); ?></span>
			<div class="leadchat-seg" data-seg>
				<input type="hidden" data-field="type" name="<?php echo esc_attr( $name ); ?>[type]" value="<?php echo esc_attr( $q['type'] ); ?>">
				<?php foreach ( $types as $val => $label ) : ?>
					<button type="button" data-val="<?php echo esc_attr( $val ); ?>" class="<?php echo $val === $q['type'] ? 'is-active' : ''; ?>" aria-pressed="<?php echo $val === $q['type'] ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>
			<p class="leadchat-help" data-hint="choice"><?php esc_html_e( 'O visitante responde clicando em um dos botões abaixo.', 'lead-chat' ); ?></p>
			<p class="leadchat-help" data-hint="text"><?php esc_html_e( 'O visitante digita uma resposta curta.', 'lead-chat' ); ?></p>
			<p class="leadchat-help" data-hint="contact"><?php esc_html_e( 'Mostra o nome e os campos de contato definidos em Configurações (WhatsApp e/ou e-mail) e envia o lead. Deixe como a última pergunta.', 'lead-chat' ); ?></p>
		</div>

		<div class="leadchat-field leadchat-only-choice">
			<div class="leadchat-field-head">
				<span class="leadchat-label"><?php esc_html_e( 'Opções de resposta', 'lead-chat' ); ?></span>
				<div class="leadchat-inline">
					<span class="leadchat-sublabel"><?php esc_html_e( 'Disposição', 'lead-chat' ); ?></span>
					<div class="leadchat-seg leadchat-seg-sm" data-seg>
						<input type="hidden" data-field="layout" name="<?php echo esc_attr( $name ); ?>[layout]" value="<?php echo esc_attr( $q['layout'] ); ?>">
						<?php foreach ( $layouts as $val => $label ) : ?>
							<button type="button" data-val="<?php echo esc_attr( $val ); ?>" class="<?php echo $val === $q['layout'] ? 'is-active' : ''; ?>" aria-pressed="<?php echo $val === $q['layout'] ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<div class="leadchat-opt-head">
				<span><?php esc_html_e( 'Texto do botão', 'lead-chat' ); ?></span>
				<span>
					<?php esc_html_e( 'Salvo no lead como', 'lead-chat' ); ?>
					<span class="leadchat-tip" title="<?php esc_attr_e( 'Valor curto gravado no lead e no CSV. Se ficar vazio, usa o texto do botão.', 'lead-chat' ); ?>">?</span>
				</span>
				<span></span>
			</div>
			<div class="leadchat-options-list">
				<?php
				foreach ( $q['options'] as $j => $opt ) {
					$this->render_option( $i, $j, $opt );
				}
				?>
			</div>
			<button type="button" class="leadchat-link-btn leadchat-add-opt">+ <?php esc_html_e( 'Adicionar opção', 'lead-chat' ); ?></button>
		</div>

		<div class="leadchat-field leadchat-cond">
			<span class="leadchat-label"><?php esc_html_e( 'Quando exibir', 'lead-chat' ); ?></span>
			<div class="leadchat-cond-row">
				<span><?php esc_html_e( 'Exibir esta pergunta', 'lead-chat' ); ?></span>
				<select data-field="cond-key" name="<?php echo esc_attr( $name ); ?>[condition][key]">
					<option value=""><?php esc_html_e( 'sempre', 'lead-chat' ); ?></option>
					<?php if ( $cond['key'] ) : ?>
						<option value="<?php echo esc_attr( $cond['key'] ); ?>" selected><?php echo esc_html( $cond['key'] ); ?></option>
					<?php endif; ?>
				</select>
				<select data-field="cond-value" name="<?php echo esc_attr( $name ); ?>[condition][value]" class="leadchat-cond-value"<?php echo $cond['key'] ? '' : ' hidden'; ?>>
					<?php if ( $cond['value'] ) : ?>
						<option value="<?php echo esc_attr( $cond['value'] ); ?>" selected><?php echo esc_html( $cond['value'] ); ?></option>
					<?php endif; ?>
				</select>
			</div>
			<p class="leadchat-help leadchat-cond-help"><?php esc_html_e( 'Use para perguntas de acompanhamento. Ex.: perguntar a idade das crianças só para quem escolheu “Em família”. Aparecem aqui apenas perguntas de botões que estão acima desta.', 'lead-chat' ); ?></p>
			<p class="leadchat-warn" hidden><?php esc_html_e( 'A pergunta usada nesta condição não está mais acima desta. Escolha outra ou reordene.', 'lead-chat' ); ?></p>
		</div>

		<details class="leadchat-adv">
			<summary><?php esc_html_e( 'Avançado', 'lead-chat' ); ?></summary>
			<div class="leadchat-field">
				<label class="leadchat-label"><?php esc_html_e( 'ID da pergunta', 'lead-chat' ); ?></label>
				<input type="text" class="leadchat-input leadchat-mono" data-field="id" data-auto="<?php echo '' === $q['id'] ? '1' : '0'; ?>" name="<?php echo esc_attr( $name ); ?>[id]" value="<?php echo esc_attr( $q['id'] ); ?>">
				<p class="leadchat-help"><?php esc_html_e( 'Nome interno da resposta nos leads e no CSV. Gerado automaticamente; só altere se souber o que está fazendo — leads antigos continuam com o ID anterior.', 'lead-chat' ); ?></p>
			</div>
		</details>

		<div class="leadchat-q-foot">
			<button type="button" class="leadchat-link-btn leadchat-move-up">↑ <?php esc_html_e( 'Subir', 'lead-chat' ); ?></button>
			<button type="button" class="leadchat-link-btn leadchat-move-down">↓ <?php esc_html_e( 'Descer', 'lead-chat' ); ?></button>
			<button type="button" class="leadchat-link-btn leadchat-dup"><?php esc_html_e( 'Duplicar', 'lead-chat' ); ?></button>
			<button type="button" class="leadchat-link-btn leadchat-del-q"><?php esc_html_e( 'Excluir pergunta', 'lead-chat' ); ?></button>
		</div>
	</div>
</div>
