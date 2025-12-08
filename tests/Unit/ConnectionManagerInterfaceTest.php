<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Gemvc\Database\Connection\Contracts\ConnectionManagerInterface;

/**
 * Test that ConnectionManagerInterface can be implemented
 */
class ConnectionManagerInterfaceTest extends TestCase
{
    /**
     * Test that ConnectionManagerInterface exists and is an interface
     */
    public function testConnectionManagerInterfaceExists(): void
    {
        $this->assertTrue(
            interface_exists(ConnectionManagerInterface::class),
            'ConnectionManagerInterface should exist'
        );
    }

    /**
     * Test that ConnectionManagerInterface has required methods
     */
    public function testConnectionManagerInterfaceHasRequiredMethods(): void
    {
        $reflection = new \ReflectionClass(ConnectionManagerInterface::class);
        
        $requiredMethods = [
            'getConnection',
            'releaseConnection',
            'getPoolStats',
            'getError',
            'setError',
            'clearError',
            'isInitialized',
        ];

        foreach ($requiredMethods as $method) {
            $this->assertTrue(
                $reflection->hasMethod($method),
                "ConnectionManagerInterface should have method: {$method}"
            );
        }
    }

    /**
     * Test that ConnectionManagerInterface does NOT have transaction methods
     * (Architectural correction #2: transactions belong to ConnectionInterface)
     */
    public function testConnectionManagerInterfaceDoesNotHaveTransactionMethods(): void
    {
        $reflection = new \ReflectionClass(ConnectionManagerInterface::class);
        
        $transactionMethods = [
            'beginTransaction',
            'commit',
            'rollback',
            'inTransaction',
        ];

        foreach ($transactionMethods as $method) {
            $this->assertFalse(
                $reflection->hasMethod($method),
                "ConnectionManagerInterface should NOT have transaction method: {$method} (SRP/DIP)"
            );
        }
    }

    /**
     * Test that getConnection() returns ?ConnectionInterface
     */
    public function testGetConnectionReturnType(): void
    {
        $reflection = new \ReflectionClass(ConnectionManagerInterface::class);
        $method = $reflection->getMethod('getConnection');
        $returnType = $method->getReturnType();

        $this->assertNotNull($returnType, 'getConnection() should have return type');
        $this->assertInstanceOf(\ReflectionNamedType::class, $returnType, 'getConnection() return type should be ReflectionNamedType');
        $this->assertEquals(
            'Gemvc\\Database\\Connection\\Contracts\\ConnectionInterface',
            $returnType->getName(),
            'getConnection() should return ConnectionInterface'
        );
        $this->assertTrue($returnType->allowsNull(), 'getConnection() should allow null');
    }

    /**
     * Test that releaseConnection() accepts ConnectionInterface
     */
    public function testReleaseConnectionParameterType(): void
    {
        $reflection = new \ReflectionClass(ConnectionManagerInterface::class);
        $method = $reflection->getMethod('releaseConnection');
        $parameters = $method->getParameters();

        $this->assertCount(1, $parameters, 'releaseConnection() should have one parameter');
        
        $param = $parameters[0];
        $type = $param->getType();
        
        $this->assertNotNull($type, 'releaseConnection() parameter should have type');
        $this->assertInstanceOf(\ReflectionNamedType::class, $type, 'releaseConnection() parameter type should be ReflectionNamedType');
        $this->assertEquals(
            'Gemvc\\Database\\Connection\\Contracts\\ConnectionInterface',
            $type->getName(),
            'releaseConnection() parameter should be ConnectionInterface'
        );
        $this->assertFalse($type->allowsNull(), 'releaseConnection() parameter should NOT allow null');
    }

    /**
     * Test that a class can implement ConnectionManagerInterface
     */
    public function testCanImplementConnectionManagerInterface(): void
    {
        $mock = $this->createMock(ConnectionManagerInterface::class);
        
        $this->assertInstanceOf(
            ConnectionManagerInterface::class,
            $mock,
            'Mock should implement ConnectionManagerInterface'
        );
    }
}
