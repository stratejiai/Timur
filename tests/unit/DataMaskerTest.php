<?php
use PHPUnit\Framework\TestCase;

final class DataMaskerTest extends TestCase {
	public function test_phone_masking_keeps_last_four_digits() {
		$this->assertSame( '*******7890', DDYAS_Data_Masker::phone( '05551237890' ) );
	}

	public function test_email_masking_keeps_domain() {
		$this->assertSame( 'a****@example.com', DDYAS_Data_Masker::email( 'aliye@example.com' ) );
	}
}
