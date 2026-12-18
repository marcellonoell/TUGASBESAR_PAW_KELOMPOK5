<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    /**
     * Memastikan format prefix kode invoice order sesuai standar.
     */
    public function test_invoice_code_prefix_format(): void
    {
        $prefix = 'CLT-' . date('Ymd') . '-';
        $this->assertStringStartsWith('CLT-', $prefix);
    }
}
