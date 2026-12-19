<?php
/**
 * Tests for AINFTMultiSig
 */

use PHPUnit\Framework\TestCase;
use Ainftmultisig\Ainftmultisig;

class AinftmultisigTest extends TestCase {
    private Ainftmultisig $instance;

    protected function setUp(): void {
        $this->instance = new Ainftmultisig(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftmultisig::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
