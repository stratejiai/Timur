<?php
use PHPUnit\Framework\TestCase;

final class OtpServiceTest extends TestCase {
	public function test_generates_6_digit_otp() {
		$service = new DDYAS_OTP_Service();
		$otp = $service->generate_code();
		$this->assertMatchesRegularExpression( '/^\d{6}$/', $otp );
	}
}
