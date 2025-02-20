<?php
/**
 * Lista de leads.
 *
 * @package LeadChat
 *
 * @var LeadChat_Admin_Leads $this
 * @var object[]             $rows       Leads desta página.
 * @var int                  $total      Total de leads.
 * @var int                  $page       Página atual.
 * @var int                  $pages      Total de páginas.
 * @var string               $export_url Link de download do CSV.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap leadchat-admin">
	<h1>
		<?php esc_html_e( 'Leads', 'lead-chat' ); ?>
		<span class="title-count"><?php echo esc_html( $total ); ?></span>
	</h1>
	<?php $this->notice(); ?>
	<p>
		<a class="button" href="<?php echo esc_url( $export_url ); ?>"><?php esc_html_e( 'Exportar CSV', 'lead-chat' ); ?></a>
	</p>
	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Data', 'lead-chat' ); ?></th>
				<th><?php esc_html_e( 'Nome', 'lead-chat' ); ?></th>
				<th><?php esc_html_e( 'WhatsApp', 'lead-chat' ); ?></th>
				<th><?php esc_html_e( 'E-mail', 'lead-chat' ); ?></th>
				<th><?php esc_html_e( 'Ações', 'lead-chat' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'Nenhum lead ainda.', 'lead-chat' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $rows as $row ) : ?>
				<?php $contact = LeadChat_Leads::contact( $row ); ?>
				<tr>
					<td><?php echo esc_html( $row->created_at ); ?></td>
					<td><?php echo esc_html( $row->nome ); ?></td>
					<td><?php $this->whatsapp_link( $contact['whatsapp'] ); ?></td>
					<td><?php $this->email_link( $contact['email'] ); ?></td>
					<td>
						<a href="<?php echo esc_url( $this->url( array( 'lead' => $row->id ) ) ); ?>"><?php esc_html_e( 'Ver', 'lead-chat' ); ?></a>
						|
						<a href="<?php echo esc_url( $this->delete_url( $row->id ) ); ?>" class="leadchat-del" onclick="return confirm('<?php echo esc_js( __( 'Excluir este lead?', 'lead-chat' ) ); ?>');"><?php esc_html_e( 'Excluir', 'lead-chat' ); ?></a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php if ( $pages > 1 ) : ?>
		<div class="tablenav">
			<div class="tablenav-pages">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'base'    => add_query_arg( 'paged', '%#%' ),
							'format'  => '',
							'current' => $page,
							'total'   => $pages,
						)
					)
				);
				?>
			</div>
		</div>
	<?php endif; ?>
</div>
