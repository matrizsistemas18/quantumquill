<?php
/**
 * Tests for quantumquill
 */

use PHPUnit\Framework\TestCase;
use Quantumquill\Quantumquill;

class QuantumquillTest extends TestCase {
    private Quantumquill $instance;

    protected function setUp(): void {
        $this->instance = new Quantumquill(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Quantumquill::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
