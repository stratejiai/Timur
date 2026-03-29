<?php
/**
 * Applications list view.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Başvurular', 'ddyas' ); ?></h1>

	<form method="get">
		<input type="hidden" name="page" value="ddyas_applications" />
		<p class="search-box">
			<input type="search" name="s" value="<?php echo esc_attr( $filters['search'] ); ?>" placeholder="<?php esc_attr_e( 'Ad, Soyad, TCKN, Telefon, E-posta, Başvuru No', 'ddyas' ); ?>" />
			<input type="date" name="date_from" value="<?php echo esc_attr( $filters['date_from'] ); ?>" />
			<input type="date" name="date_to" value="<?php echo esc_attr( $filters['date_to'] ); ?>" />
			<select name="status">
				<option value=""><?php esc_html_e( 'Durum (Tümü)', 'ddyas' ); ?></option>
				<?php foreach ( DDYAS_Application_Validator::STATUSES as $status ) : ?>
					<option value="<?php echo esc_attr( $status ); ?>" <?php selected( $filters['status'], $status ); ?>><?php echo esc_html( $status ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="application_type">
				<option value=""><?php esc_html_e( 'Başvuru Türü (Tümü)', 'ddyas' ); ?></option>
				<?php foreach ( DDYAS_Application_Validator::APPLICATION_TYPES as $type ) : ?>
					<option value="<?php echo esc_attr( $type ); ?>" <?php selected( $filters['application_type'], $type ); ?>><?php echo esc_html( $type ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="membership_category">
				<option value=""><?php esc_html_e( 'Üyelik Kategorisi (Tümü)', 'ddyas' ); ?></option>
				<?php foreach ( DDYAS_Application_Validator::MEMBERSHIP_CATEGORIES as $category ) : ?>
					<option value="<?php echo esc_attr( $category ); ?>" <?php selected( $filters['membership_category'], $category ); ?>><?php echo esc_html( $category ); ?></option>
				<?php endforeach; ?>
			</select>
			<button class="button"><?php esc_html_e( 'Filtrele', 'ddyas' ); ?></button>
		</p>
	</form>

	<table class="widefat striped">
		<thead>
		<tr>
			<th><?php esc_html_e( 'Başvuru No', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Ad Soyad', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Telefon', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'E-Posta', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Başvuru Türü', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Üyelik Kategorisi', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Durum', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Kaynak Kanal', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Oluşturma Tarihi', 'ddyas' ); ?></th>
			<th><?php esc_html_e( 'Aksiyonlar', 'ddyas' ); ?></th>
		</tr>
		</thead>
		<tbody>
		<?php if ( empty( $applications ) ) : ?>
			<tr><td colspan="10"><?php esc_html_e( 'Kayıt bulunamadı.', 'ddyas' ); ?></td></tr>
		<?php else : ?>
			<?php foreach ( $applications as $application ) : ?>
				<tr>
					<td><?php echo esc_html( $application['application_no'] ); ?></td>
					<td><?php echo esc_html( $application['first_name'] . ' ' . $application['last_name'] ); ?></td>
					<td><?php echo esc_html( current_user_can( 'manage_options' ) ? $application['phone'] : DDYAS_Data_Masker::phone( $application['phone'] ) ); ?></td>
					<td><?php echo esc_html( current_user_can( 'manage_options' ) ? $application['email'] : DDYAS_Data_Masker::email( $application['email'] ) ); ?></td>
					<td><?php echo esc_html( $application['application_type'] ); ?></td>
					<td><?php echo esc_html( $application['membership_category'] ); ?></td>
					<td><?php echo esc_html( $application['status'] ); ?></td>
					<td><?php echo esc_html( $application['source_channel'] ); ?></td>
					<td><?php echo esc_html( $application['created_at'] ); ?></td>
					<td>
						<a href="<?php echo esc_url( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application['id'] ), admin_url( 'admin.php' ) ) ); ?>"><?php esc_html_e( 'Görüntüle', 'ddyas' ); ?></a>
						|
						<form style="display:inline-block" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( 'ddyas_update_status' ); ?>
							<input type="hidden" name="action" value="ddyas_update_status" />
							<input type="hidden" name="application_id" value="<?php echo esc_attr( $application['id'] ); ?>" />
							<select name="status">
								<?php foreach ( DDYAS_Application_Validator::STATUSES as $status ) : ?>
									<option value="<?php echo esc_attr( $status ); ?>" <?php selected( $application['status'], $status ); ?>><?php echo esc_html( $status ); ?></option>
								<?php endforeach; ?>
							</select>
							<button class="button button-small"><?php esc_html_e( 'Durum Güncelle', 'ddyas' ); ?></button>
						</form>
					</td>
				</tr>
			<?php endforeach; ?>
		<?php endif; ?>
		</tbody>
	</table>
</div>
