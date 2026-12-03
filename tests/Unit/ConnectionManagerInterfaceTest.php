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
     * Test that releaseConnection() accepts ConnectionInterface and optional bool $discard = false
     */
    public function testReleaseConnectionParameterType(): void
    {
        $reflection = new \ReflectionClass(ConnectionManagerInterface::class);
        $method = $reflection->getMethod('releaseConnection');
        $parameters = $method->getParameters();

        $this->assertCount(2, $parameters, 'releaseConnection() should have two parameters');

        $connectionParam = $parameters[0];
        $connectionType = $connectionParam->getType();

        $this->assertNotNull($connectionType, 'releaseConnection() first parameter should have type');
        $this->assertInstanceOf(\ReflectionNamedType::class, $connectionType, 'releaseConnection() first parameter type should be ReflectionNamedType');
        $this->assertEquals(
            'Gemvc\\Database\\Connection\\Contracts\\ConnectionInterface',
            $connectionType->getName(),
            'releaseConnection() first parameter should be ConnectionInterface'
        );
        $this->assertFalse($connectionType->allowsNull(), 'releaseConnection() first parameter should NOT allow null');

        $discardParam = $parameters[1];
        $discardType = $discardParam->getType();

        $this->assertEquals('discard', $discardParam->getName(), 'Second parameter should be named discard');
        $this->assertNotNull($discardType, 'discard parameter should have type');
        $this->assertInstanceOf(\ReflectionNamedType::class, $discardType, 'discard parameter type should be ReflectionNamedType');
        $this->assertEquals('bool', $discardType->getName(), 'discard parameter should be bool');
        $this->assertTrue($discardParam->isDefaultValueAvailable(), 'discard parameter should have a default value');
        $this->assertFalse($discardParam->getDefaultValue(), 'discard parameter should default to false');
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
