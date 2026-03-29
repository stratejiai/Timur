<?php
use PHPUnit\Framework\TestCase;

final class AuditRepositoryTest extends TestCase {
	public function test_normalize_limit_defaults_to_300() {
		$this->assertSame( 300, DDYAS_Audit_Repository::normalize_limit( 0 ) );
		$this->assertSame( 300, DDYAS_Audit_Repository::normalize_limit( -20 ) );
		$this->assertSame( 12, DDYAS_Audit_Repository::normalize_limit( 12 ) );
	}
}
