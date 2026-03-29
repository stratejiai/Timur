<?php
use PHPUnit\Framework\TestCase;

final class ApplicationValidatorTest extends TestCase {
	public function test_rejects_missing_required_fields() {
		$validator = new DDYAS_Application_Validator();
		$errors = $validator->validate(
			array(
				'first_name' => '',
				'last_name' => '',
				'phone' => '',
				'email' => '',
				'national_id' => '',
				'status' => 'submitted',
				'application_type' => 'manual',
				'source_channel' => 'admin',
				'membership_category' => 'asil',
			)
		);
		$this->assertArrayHasKey( 'first_name', $errors );
		$this->assertArrayHasKey( 'last_name', $errors );
		$this->assertArrayHasKey( 'contact', $errors );
	}
}
