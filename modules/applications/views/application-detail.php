<?php
/**
 * Application detail view.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $application ) ) {
	echo '<div class="wrap"><h1>' . esc_html__( 'Başvuru bulunamadı.', 'ddyas' ) . '</h1></div>';
	return;
}

$pdf_payload = get_transient( 'ddyas_pdf_payload_' . get_current_user_id() );
?>
<div class="wrap">
	<h1><?php echo esc_html( sprintf( __( 'Başvuru Detayı: %s', 'ddyas' ), $application['application_no'] ) ); ?></h1>
	<h2 class="nav-tab-wrapper">
		<a href="#kisi" class="nav-tab nav-tab-active"><?php esc_html_e( 'Kişi Bilgileri', 'ddyas' ); ?></a>
		<a href="#iletisim" class="nav-tab"><?php esc_html_e( 'İletişim Bilgileri', 'ddyas' ); ?></a>
		<a href="#basvuru" class="nav-tab"><?php esc_html_e( 'Başvuru Bilgileri', 'ddyas' ); ?></a>
		<a href="#belge" class="nav-tab"><?php esc_html_e( 'Belgeler / İmza', 'ddyas' ); ?></a>
		<a href="#odeme" class="nav-tab"><?php esc_html_e( 'Ödeme', 'ddyas' ); ?></a>
		<a href="#kurul" class="nav-tab"><?php esc_html_e( 'Kurul Kararı', 'ddyas' ); ?></a>
		<a href="#uyelik" class="nav-tab"><?php esc_html_e( 'Üyeliğe Dönüşüm', 'ddyas' ); ?></a>
	</h2>

	<h3 id="kisi"><?php esc_html_e( 'Kişi Bilgileri', 'ddyas' ); ?></h3>
	<p><?php echo esc_html( $application['first_name'] . ' ' . $application['last_name'] ); ?></p>
	<p><?php echo esc_html( $application['national_id'] ); ?> | <?php echo esc_html( $application['birth_date'] ); ?></p>

	<h3 id="iletisim"><?php esc_html_e( 'İletişim Bilgileri', 'ddyas' ); ?></h3>
	<p><?php echo esc_html( $application['phone'] ); ?> | <?php echo esc_html( $application['email'] ); ?></p>
	<p><?php echo esc_html( $application['district'] ); ?> / <?php echo esc_html( $application['city'] ); ?> / <?php echo esc_html( $application['country'] ); ?></p>

	<h3 id="basvuru"><?php esc_html_e( 'Başvuru Bilgileri', 'ddyas' ); ?></h3>
	<p><?php echo esc_html( $application['application_type'] ); ?> | <?php echo esc_html( $application['membership_category'] ); ?> | <?php echo esc_html( $application['status'] ); ?></p>

	<h3 id="belge"><?php esc_html_e( 'Belge Yükleme ve İmza', 'ddyas' ); ?></h3>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
		<?php wp_nonce_field( 'ddyas_upload_document' ); ?>
		<input type="hidden" name="action" value="ddyas_upload_document" />
		<input type="hidden" name="application_id" value="<?php echo esc_attr( $application['id'] ); ?>" />
		<p>
			<select name="document_type">
				<option value="application_form">Başvuru Formu</option>
				<option value="id_copy">Kimlik Kopyası</option>
				<option value="signature_doc">İmza Belgesi</option>
				<option value="other">Diğer</option>
			</select>
			<select name="signature_type">
				<option value="none">Yok</option>
				<option value="wet">Islak İmza</option>
				<option value="digital">Dijital İmza</option>
				<option value="e-sign">E-İmza (Placeholder)</option>
			</select>
		</p>
		<p><input type="file" name="document_file" required /></p>
		<p><button class="button button-primary">Belgeyi Yükle</button></p>
	</form>

	<h4>Zorunlu Belge Checklist</h4>
	<ul>
		<?php if ( empty( $required_docs ) ) : ?>
			<li>application_form (bekleniyor)</li>
			<li>id_copy (bekleniyor)</li>
			<li>signature_doc (bekleniyor)</li>
		<?php else : ?>
			<?php foreach ( $required_docs as $required_doc ) : ?>
				<li><?php echo esc_html( $required_doc['document_type'] ); ?> - <?php echo esc_html( (int) $required_doc['is_completed'] ? 'tamamlandı' : 'bekleniyor' ); ?></li>
			<?php endforeach; ?>
		<?php endif; ?>
	</ul>

	<table class="widefat striped">
		<thead><tr><th>Dosya</th><th>Tür</th><th>Versiyon</th><th>Tarih</th><th>İşlem</th></tr></thead>
		<tbody>
			<?php if ( empty( $documents ) ) : ?>
				<tr><td colspan="5">Henüz belge yüklenmedi.</td></tr>
			<?php else : ?>
				<?php foreach ( $documents as $document ) : ?>
					<tr>
						<td><a href="<?php echo esc_url( $document['file_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $document['file_name'] ); ?></a></td>
						<td><?php echo esc_html( $document['document_type'] ); ?></td>
						<td><?php echo esc_html( $document['version_no'] ); ?></td>
						<td><?php echo esc_html( $document['created_at'] ); ?></td>
						<td>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<?php wp_nonce_field( 'ddyas_delete_document' ); ?>
								<input type="hidden" name="action" value="ddyas_delete_document" />
								<input type="hidden" name="application_id" value="<?php echo esc_attr( $application['id'] ); ?>" />
								<input type="hidden" name="document_id" value="<?php echo esc_attr( $document['id'] ); ?>" />
								<button class="button button-small">Soft Delete</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>

	<h3 id="odeme">Ödeme İşlemi</h3>
	<p>Manuel ödeme girişi için <a href="<?php echo esc_url( admin_url( 'admin.php?page=ddyas_payments' ) ); ?>">Ödemeler</a> ekranını kullanın.</p>

	<h3 id="kurul">Kurul Kararı</h3>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'ddyas_board_decision' ); ?>
		<input type="hidden" name="action" value="ddyas_board_decision" />
		<input type="hidden" name="application_id" value="<?php echo esc_attr( $application['id'] ); ?>" />
		<p>
			<select name="decision">
				<option value="under_review">under_review</option>
				<option value="approved">approved</option>
				<option value="rejected">rejected</option>
			</select>
		</p>
		<p><textarea name="decision_note" rows="3" class="large-text" placeholder="Karar notu"></textarea></p>
		<p><button class="button">Kararı Kaydet</button></p>
	</form>

	<h3 id="uyelik">Üyeliğe Dönüşüm</h3>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'ddyas_convert_to_member' ); ?>
		<input type="hidden" name="action" value="ddyas_convert_to_member" />
		<input type="hidden" name="application_id" value="<?php echo esc_attr( $application['id'] ); ?>" />
		<p><button class="button button-primary">Onaylı Başvuruyu Üyeye Dönüştür</button></p>
	</form>

	<h3>Başvuru PDF Altyapısı (Placeholder)</h3>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'ddyas_generate_pdf_payload' ); ?>
		<input type="hidden" name="action" value="ddyas_generate_pdf_payload" />
		<input type="hidden" name="application_id" value="<?php echo esc_attr( $application['id'] ); ?>" />
		<p><button class="button">PDF Payload Oluştur</button></p>
	</form>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'ddyas_download_application_pdf' ); ?>
		<input type="hidden" name="action" value="ddyas_download_application_pdf" />
		<input type="hidden" name="application_id" value="<?php echo esc_attr( $application['id'] ); ?>" />
		<p><button class="button button-secondary">PDF İndir</button></p>
	</form>

	<?php if ( ! empty( $pdf_payload ) ) : ?>
		<pre><?php echo esc_html( wp_json_encode( $pdf_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) ); ?></pre>
	<?php endif; ?>
</div>
