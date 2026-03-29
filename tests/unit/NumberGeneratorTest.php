<?php
use PHPUnit\Framework\TestCase;

final class NumberGeneratorTest extends TestCase {
	public function test_member_number_format() {
		$generator = new DDYAS_Application_Number_Generator();
		$number = $generator->generate_from_id( 15 );
		$this->assertMatchesRegularExpression( '/^[A-Z]+-\d{4}-\d{6}$/', $number );
	}
}
