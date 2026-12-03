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
            'release',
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
     * Test that release() takes no parameters and returns void
     */
    public function testReleaseMethodSignature(): void
    {
        $reflection = new \ReflectionClass(ConnectionInterface::class);
        $method = $reflection->getMethod('release');
        $parameters = $method->getParameters();

        $this->assertCount(0, $parameters, 'release() should take no parameters');

        $returnType = $method->getReturnType();
        $this->assertNotNull($returnType, 'release() should have return type');
        $this->assertInstanceOf(\ReflectionNamedType::class, $returnType, 'release() return type should be ReflectionNamedType');
        $this->assertEquals('void', $returnType->getName(), 'release() should return void');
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
