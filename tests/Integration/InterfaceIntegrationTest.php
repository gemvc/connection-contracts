<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Gemvc\Database\Connection\Contracts\ConnectionInterface;
use Gemvc\Database\Connection\Contracts\ConnectionManagerInterface;

/**
 * Integration test: Verify interfaces work together correctly
 */
class InterfaceIntegrationTest extends TestCase
{
    /**
     * Test that ConnectionManagerInterface returns ConnectionInterface
     */
    public function testManagerReturnsConnectionInterface(): void
    {
        $manager = $this->createMock(ConnectionManagerInterface::class);
        $connection = $this->createMock(ConnectionInterface::class);
        
        $manager->method('getConnection')
            ->willReturn($connection);
        
        $result = $manager->getConnection();
        
        $this->assertInstanceOf(
            ConnectionInterface::class,
            $result,
            'Manager should return ConnectionInterface'
        );
    }

    /**
     * Test that ConnectionInterface returns ?object from getConnection()
     */
    public function testConnectionReturnsObject(): void
    {
        $connection = $this->createMock(ConnectionInterface::class);
        $pdo = new \PDO('sqlite::memory:');
        
        $connection->method('getConnection')
            ->willReturn($pdo);
        
        $result = $connection->getConnection();
        
        $this->assertIsObject($result, 'getConnection() should return object');
        $this->assertInstanceOf(\PDO::class, $result, 'Should return PDO instance');
    }

    /**
     * Test that ConnectionInterface can return null
     */
    public function testConnectionCanReturnNull(): void
    {
        $connection = $this->createMock(ConnectionInterface::class);
        
        $connection->method('getConnection')
            ->willReturn(null);
        
        $result = $connection->getConnection();
        
        $this->assertNull($result, 'getConnection() can return null');
    }

    /**
     * Test type checking pattern (as required for PHPStan Level 9)
     */
    public function testTypeCheckingPattern(): void
    {
        $connection = $this->createMock(ConnectionInterface::class);
        $pdo = new \PDO('sqlite::memory:');
        
        $connection->method('getConnection')
            ->willReturn($pdo);
        
        $driver = $connection->getConnection();
        
        // This is the pattern consumers must use
        if ($driver instanceof \PDO) {
            // PHPStan knows $driver is \PDO here
            // Verify type narrowing works by using PDO-specific method
            $this->assertIsString($driver->getAttribute(\PDO::ATTR_SERVER_VERSION));
        } else {
            $this->fail('Should be PDO instance');
        }
    }

    /**
     * Test that transactions are on Connection, not Manager
     */
    public function testTransactionsAreOnConnection(): void
    {
        $connection = $this->createMock(ConnectionInterface::class);
        
        $connection->method('beginTransaction')
            ->willReturn(true);
        $connection->method('commit')
            ->willReturn(true);
        $connection->method('inTransaction')
            ->willReturn(true);
        
        // Transactions should be called on connection
        $this->assertTrue($connection->beginTransaction());
        $this->assertTrue($connection->inTransaction());
        $this->assertTrue($connection->commit());
        
        // Manager should NOT have transaction methods (use reflection on interface, not mock)
        $reflection = new \ReflectionClass(ConnectionManagerInterface::class);
        $this->assertFalse(
            $reflection->hasMethod('beginTransaction'),
            'Manager should NOT have beginTransaction (SRP/DIP)'
        );
    }
}
