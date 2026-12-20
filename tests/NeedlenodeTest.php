<?php
/**
 * Tests for needlenode
 */

use PHPUnit\Framework\TestCase;
use Needlenode\Needlenode;

class NeedlenodeTest extends TestCase {
    private Needlenode $instance;

    protected function setUp(): void {
        $this->instance = new Needlenode(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Needlenode::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
