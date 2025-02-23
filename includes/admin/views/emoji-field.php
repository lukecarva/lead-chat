<?php
/**
 * Campo do seletor de emoji: input oculto + botão com preview (ver assets/js/admin/emoji-field.js).
 *
 * @package LeadChat
 *
 * @var string $key   Chave da configuração.
 * @var string $value Emoji atual.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="leadchat-emoji-field" data-emoji-field>
	<input type="hidden" name="s[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	<button type="button" class="leadchat-emoji-btn" aria-haspopup="dialog" aria-expanded="false">
		<span class="leadchat-emoji-preview" aria-hidden="true"><?php echo esc_html( $value ); ?></span>
		<?php esc_html_e( 'Escolher emoji', 'lead-chat' ); ?>
	</button>
</div>
