<?php
/**
 * Application PDF template.
 *
 * @var array $application
 * @var array $documents
 */
?>
<h1>Başvuru Özeti</h1>
<p><strong>Başvuru No:</strong> <?php echo esc_html( $application['application_no'] ?? '' ); ?></p>
<p><strong>Ad Soyad:</strong> <?php echo esc_html( trim( ( $application['first_name'] ?? '' ) . ' ' . ( $application['last_name'] ?? '' ) ) ); ?></p>
<p><strong>Durum:</strong> <?php echo esc_html( $application['status'] ?? '' ); ?></p>
<p><strong>E-posta:</strong> <?php echo esc_html( $application['email'] ?? '' ); ?></p>
<h3>Belgeler</h3>
<ul>
	<?php foreach ( $documents as $document ) : ?>
		<li><?php echo esc_html( $document['document_type'] . ' - ' . $document['file_name'] ); ?></li>
	<?php endforeach; ?>
</ul>
