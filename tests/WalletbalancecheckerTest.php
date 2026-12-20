<?php
/**
 * Tests for walletbalancechecker
 */

use PHPUnit\Framework\TestCase;
use Walletbalancechecker\Walletbalancechecker;

class WalletbalancecheckerTest extends TestCase {
    private Walletbalancechecker $instance;

    protected function setUp(): void {
        $this->instance = new Walletbalancechecker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Walletbalancechecker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
