<?php
/**
 * Uma linha de opção de uma pergunta de escolha.
 *
 * @package LeadChat
 *
 * @var array  $opt  Opção: label, value.
 * @var string $name Prefixo do name do campo, q[i][options][j].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="leadchat-opt" data-opt>
	<input type="text" class="leadchat-input" data-field="opt-label" name="<?php echo esc_attr( $name ); ?>[label]" value="<?php echo esc_attr( $opt['label'] ); ?>" placeholder="<?php esc_attr_e( 'Ex.: 🏖️ Praia e sol', 'lead-chat' ); ?>">
	<input type="text" class="leadchat-input leadchat-input-muted" data-field="opt-value" name="<?php echo esc_attr( $name ); ?>[value]" value="<?php echo esc_attr( $opt['value'] ); ?>" placeholder="<?php esc_attr_e( 'igual ao texto', 'lead-chat' ); ?>">
	<button type="button" class="leadchat-icon-btn leadchat-remove-opt" aria-label="<?php esc_attr_e( 'Remover opção', 'lead-chat' ); ?>">&times;</button>
</div>
