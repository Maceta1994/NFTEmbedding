<?php
/**
 * Tests for NFTEmbedding
 */

use PHPUnit\Framework\TestCase;
use Nftembedding\Nftembedding;

class NftembeddingTest extends TestCase {
    private Nftembedding $instance;

    protected function setUp(): void {
        $this->instance = new Nftembedding(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Nftembedding::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
