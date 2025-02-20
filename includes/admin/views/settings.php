<?php
/**
 * Página de configurações.
 *
 * @package LeadChat
 *
 * @var LeadChat_Admin_Settings $this
 * @var array                   $s Configurações atuais.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap leadchat-admin">
	<h1><?php esc_html_e( 'Configurações', 'lead-chat' ); ?></h1>
	<?php $this->notice(); ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="<?php echo esc_attr( LeadChat_Admin_Settings::SAVE_ACTION ); ?>">
		<?php wp_nonce_field( LeadChat_Admin_Settings::SAVE_ACTION ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Ativo', 'lead-chat' ); ?></th>
				<td><label><input type="checkbox" name="s[enabled]" value="1" <?php checked( $s['enabled'], 1 ); ?>> <?php esc_html_e( 'Exibir o Lead Chat no site', 'lead-chat' ); ?></label></td>
			</tr>
			<tr>
				<th><label for="leadchat-title"><?php esc_html_e( 'Nome do chat', 'lead-chat' ); ?></label></th>
				<td>
					<input type="text" id="leadchat-title" name="s[title]" value="<?php echo esc_attr( $s['title'] ); ?>" class="regular-text" maxlength="60" placeholder="<?php echo esc_attr( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ); ?>">
					<p class="description"><?php esc_html_e( 'Aparece no topo da conversa. Em branco, usa o nome do site.', 'lead-chat' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><label for="leadchat-subtitle"><?php esc_html_e( 'Subtítulo', 'lead-chat' ); ?></label></th>
				<td>
					<input type="text" id="leadchat-subtitle" name="s[subtitle]" value="<?php echo esc_attr( $s['subtitle'] ); ?>" class="regular-text" maxlength="80" placeholder="<?php echo esc_attr( LeadChat_Settings::default_subtitle() ); ?>">
					<p class="description"><?php esc_html_e( 'Linha menor abaixo do nome. Em branco, usa o texto padrão.', 'lead-chat' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Ícone do botão', 'lead-chat' ); ?></th>
				<td>
					<?php $this->emoji_field( 'launcher', $s['launcher'] ); ?>
					<p class="description"><?php esc_html_e( 'Emoji do botão redondo que fica no canto da tela e abre a conversa.', 'lead-chat' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Avatar da conversa', 'lead-chat' ); ?></th>
				<td>
					<?php $this->emoji_field( 'avatar', $s['avatar'] ); ?>
					<p class="description"><?php esc_html_e( 'Emoji que aparece ao lado da mensagem de boas-vindas, como a “foto” de quem está conversando.', 'lead-chat' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Cor do botão', 'lead-chat' ); ?></th>
				<td><input type="color" name="s[bubble_color]" value="<?php echo esc_attr( $s['bubble_color'] ); ?>"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Cor de destaque', 'lead-chat' ); ?></th>
				<td><input type="color" name="s[accent_color]" value="<?php echo esc_attr( $s['accent_color'] ); ?>"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Mensagem de boas-vindas', 'lead-chat' ); ?></th>
				<td><textarea name="s[intro]" rows="2" class="large-text"><?php echo esc_textarea( $s['intro'] ); ?></textarea></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Mensagem final', 'lead-chat' ); ?></th>
				<td><textarea name="s[final]" rows="3" class="large-text"><?php echo esc_textarea( $s['final'] ); ?></textarea></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'E-mails de notificação', 'lead-chat' ); ?></th>
				<td>
					<input type="text" name="s[notify_emails]" value="<?php echo esc_attr( $s['notify_emails'] ); ?>" class="large-text">
					<p class="description"><?php esc_html_e( 'Separe vários por vírgula. Deixe em branco para não enviar e-mail.', 'lead-chat' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Dados de contato do lead', 'lead-chat' ); ?></th>
				<td>
					<fieldset>
						<label><input type="checkbox" name="s[ask_whatsapp]" value="1" <?php checked( $s['ask_whatsapp'], 1 ); ?>> <?php esc_html_e( 'Pedir WhatsApp', 'lead-chat' ); ?></label><br>
						<label><input type="checkbox" name="s[ask_email]" value="1" <?php checked( $s['ask_email'], 1 ); ?>> <?php esc_html_e( 'Pedir e-mail', 'lead-chat' ); ?></label>
					</fieldset>
					<p class="description"><?php esc_html_e( 'Campos pedidos no formulário final, além do nome. Os marcados são obrigatórios e ficam salvos no lead. Pelo menos um precisa ficar ativo.', 'lead-chat' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Texto de consentimento (LGPD)', 'lead-chat' ); ?></th>
				<td>
					<input type="text" name="s[consent_text]" value="<?php echo esc_attr( $s['consent_text'] ); ?>" class="large-text">
					<p class="description"><?php esc_html_e( 'Se preenchido, exige um checkbox antes de enviar.', 'lead-chat' ); ?></p>
				</td>
			</tr>
		</table>
		<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Salvar', 'lead-chat' ); ?></button></p>
	</form>
</div>
