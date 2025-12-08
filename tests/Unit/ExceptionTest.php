<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Gemvc\Database\Connection\Contracts\Exception\ConnectionException;
use Gemvc\Database\Connection\Contracts\Exception\ConnectionFailedException;
use Gemvc\Database\Connection\Contracts\Exception\TransactionException;

/**
 * Test exception classes
 */
class ExceptionTest extends TestCase
{
    /**
     * Test that ConnectionException exists and extends Exception
     */
    public function testConnectionExceptionExists(): void
    {
        $this->assertTrue(
            class_exists(ConnectionException::class),
            'ConnectionException should exist'
        );
        
        $this->assertInstanceOf(
            \Exception::class,
            new ConnectionException(),
            'ConnectionException should extend Exception'
        );
    }

    /**
     * Test that ConnectionFailedException exists and extends ConnectionException
     */
    public function testConnectionFailedExceptionExists(): void
    {
        $this->assertTrue(
            class_exists(ConnectionFailedException::class),
            'ConnectionFailedException should exist'
        );
        
        $this->assertInstanceOf(
            ConnectionException::class,
            new ConnectionFailedException(),
            'ConnectionFailedException should extend ConnectionException'
        );
    }

    /**
     * Test that TransactionException exists and extends ConnectionException
     */
    public function testTransactionExceptionExists(): void
    {
        $this->assertTrue(
            class_exists(TransactionException::class),
            'TransactionException should exist'
        );
        
        $this->assertInstanceOf(
            ConnectionException::class,
            new TransactionException(),
            'TransactionException should extend ConnectionException'
        );
    }

    /**
     * Test that exceptions can be thrown and caught
     */
    public function testExceptionsCanBeThrown(): void
    {
        try {
            throw new ConnectionFailedException('Connection failed');
            $this->fail('Should have thrown ConnectionFailedException');
        } catch (ConnectionFailedException $e) {
            $this->assertEquals('Connection failed', $e->getMessage());
        }

        try {
            throw new TransactionException('Transaction failed');
            $this->fail('Should have thrown TransactionException');
        } catch (TransactionException $e) {
            $this->assertEquals('Transaction failed', $e->getMessage());
        }
    }
}
