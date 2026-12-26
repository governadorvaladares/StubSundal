<?php
/**
 * Tests for StubSundal
 */

use PHPUnit\Framework\TestCase;
use Stubsundal\Stubsundal;

class StubsundalTest extends TestCase {
    private Stubsundal $instance;

    protected function setUp(): void {
        $this->instance = new Stubsundal(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Stubsundal::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
