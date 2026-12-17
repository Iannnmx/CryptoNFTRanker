<?php
/**
 * Tests for CryptoNFTRanker
 */

use PHPUnit\Framework\TestCase;
use Cryptonftranker\Cryptonftranker;

class CryptonftrankerTest extends TestCase {
    private Cryptonftranker $instance;

    protected function setUp(): void {
        $this->instance = new Cryptonftranker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptonftranker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
