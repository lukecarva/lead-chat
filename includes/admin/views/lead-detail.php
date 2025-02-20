<?php
/**
 * Detalhe de um lead.
 *
 * @package LeadChat
 *
 * @var LeadChat_Admin_Leads $this
 * @var object               $row     Linha do lead.
 * @var array                $contact whatsapp, email.
 * @var array                $answers ID da pergunta => resposta.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap leadchat-admin">
	<h1><?php esc_html_e( 'Lead', 'lead-chat' ); ?> #<?php echo esc_html( $row->id ); ?></h1>
	<p><a href="<?php echo esc_url( $this->url() ); ?>">&larr; <?php esc_html_e( 'Voltar', 'lead-chat' ); ?></a></p>
	<table class="widefat striped" style="max-width:640px">
		<tbody>
			<tr><th><?php esc_html_e( 'Data', 'lead-chat' ); ?></th><td><?php echo esc_html( $row->created_at ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Nome', 'lead-chat' ); ?></th><td><?php echo esc_html( $row->nome ); ?></td></tr>
			<?php if ( $contact['whatsapp'] ) : ?>
				<tr><th><?php esc_html_e( 'WhatsApp', 'lead-chat' ); ?></th><td><?php $this->whatsapp_link( $contact['whatsapp'] ); ?></td></tr>
			<?php endif; ?>
			<?php if ( $contact['email'] ) : ?>
				<tr><th><?php esc_html_e( 'E-mail', 'lead-chat' ); ?></th><td><?php $this->email_link( $contact['email'] ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $answers as $key => $value ) : ?>
				<tr>
					<th><?php echo esc_html( LeadChat_Leads::field_label( $key ) ); ?></th>
					<td><?php echo esc_html( LeadChat_Leads::value_text( $value ) ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
