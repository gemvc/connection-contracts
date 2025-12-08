<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Gemvc\Database\Connection\Contracts\ConnectionInterface;

/**
 * Test that ConnectionInterface can be implemented
 */
class ConnectionInterfaceTest extends TestCase
{
    /**
     * Test that ConnectionInterface exists and is an interface
     */
    public function testConnectionInterfaceExists(): void
    {
        $this->assertTrue(
            interface_exists(ConnectionInterface::class),
            'ConnectionInterface should exist'
        );
    }

    /**
     * Test that ConnectionInterface has required methods
     */
    public function testConnectionInterfaceHasRequiredMethods(): void
    {
        $reflection = new \ReflectionClass(ConnectionInterface::class);
        
        $requiredMethods = [
            'getConnection',
            'releaseConnection',
            'beginTransaction',
            'commit',
            'rollback',
            'inTransaction',
            'getError',
            'setError',
            'clearError',
            'isInitialized',
        ];

        foreach ($requiredMethods as $method) {
            $this->assertTrue(
                $reflection->hasMethod($method),
                "ConnectionInterface should have method: {$method}"
            );
        }
    }

    /**
     * Test that getConnection() returns ?object
     */
    public function testGetConnectionReturnType(): void
    {
        $reflection = new \ReflectionClass(ConnectionInterface::class);
        $method = $reflection->getMethod('getConnection');
        $returnType = $method->getReturnType();

        $this->assertNotNull($returnType, 'getConnection() should have return type');
        $this->assertInstanceOf(\ReflectionNamedType::class, $returnType, 'getConnection() return type should be ReflectionNamedType');
        $this->assertEquals('object', $returnType->getName(), 'getConnection() should return object');
        $this->assertTrue($returnType->allowsNull(), 'getConnection() should allow null');
    }

    /**
     * Test that releaseConnection() accepts ?object
     */
    public function testReleaseConnectionParameterType(): void
    {
        $reflection = new \ReflectionClass(ConnectionInterface::class);
        $method = $reflection->getMethod('releaseConnection');
        $parameters = $method->getParameters();

        $this->assertCount(1, $parameters, 'releaseConnection() should have one parameter');
        
        $param = $parameters[0];
        $type = $param->getType();
        
        $this->assertNotNull($type, 'releaseConnection() parameter should have type');
        $this->assertInstanceOf(\ReflectionNamedType::class, $type, 'releaseConnection() parameter type should be ReflectionNamedType');
        $this->assertEquals('object', $type->getName(), 'releaseConnection() parameter should be object');
        $this->assertTrue($type->allowsNull(), 'releaseConnection() parameter should allow null');
    }

    /**
     * Test that transaction methods exist
     */
    public function testTransactionMethodsExist(): void
    {
        $reflection = new \ReflectionClass(ConnectionInterface::class);
        
        $transactionMethods = [
            'beginTransaction',
            'commit',
            'rollback',
            'inTransaction',
        ];

        foreach ($transactionMethods as $method) {
            $this->assertTrue(
                $reflection->hasMethod($method),
                "ConnectionInterface should have transaction method: {$method}"
            );
            
            $methodReflection = $reflection->getMethod($method);
            $returnType = $methodReflection->getReturnType();
            
            $this->assertNotNull($returnType, "{$method}() should have return type");
            $this->assertInstanceOf(\ReflectionNamedType::class, $returnType, "{$method}() return type should be ReflectionNamedType");
            $this->assertEquals('bool', $returnType->getName(), "{$method}() should return bool");
        }
    }

    /**
     * Test that a class can implement ConnectionInterface
     */
    public function testCanImplementConnectionInterface(): void
    {
        $mock = $this->createMock(ConnectionInterface::class);
        
        $this->assertInstanceOf(
            ConnectionInterface::class,
            $mock,
            'Mock should implement ConnectionInterface'
        );
    }
}
