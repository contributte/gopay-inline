<?php declare(strict_types = 1);

/**
 * Test: Api\Lists\PaymentInstrument
 */

use Contributte\GopayInline\Api\Lists\PaymentInstrument;
use Contributte\Tester\Toolkit;
use Tester\Assert;

require __DIR__ . '/../../../../bootstrap.php';

// All
Toolkit::test(function (): void {
	Assert::count(11, PaymentInstrument::all());
});
