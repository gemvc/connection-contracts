<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection;

use Gemvc\Database\Connection\Contracts\ConnectionInterface;
use Gemvc\Database\Connection\Contracts\ConnectionManagerInterface;

/**
 * Connection Manager Adapter
 * 
 * Adapts a legacy manager (from framework) to the new ConnectionManagerInterface.
 * This allows the framework to use new contracts while maintaining backward compatibility.
 * 
 * **Architectural Note:**
 * - Wraps legacy manager (framework-specific)
 * - Returns ConnectionInterface (not driver directly)
 * - Delegates transactions to Connection (architectural correction #2)
 * - Uses adapter factory pattern for creating connection adapters
 */
class ConnectionManagerAdapter implements ConnectionManagerInterface
{
    private object $legacyManager;
    
    /** @var \Closure Factory for creating connection adapters from drivers */
    private \Closure $adapterFactory;
    
    /** @var array<string, ConnectionInterface> Active connections by pool name */
    private array $activeConnections = [];

    /**
     * @param object $legacyManager The legacy manager instance (from framework)
     * @param \Closure|null $adapterFactory Factory for creating ConnectionInterface from driver objects
     *                                      Signature: fn(object $driver): ConnectionInterface
     */
    public function __construct(
        object $legacyManager,
        ?\Closure $adapterFactory = null
    ) {
        $this->legacyManager = $legacyManager;
        
        // Default factory throws exception - framework must provide one
        $this->adapterFactory = $adapterFactory ?? function (object $driver): ConnectionInterface {
            throw new \RuntimeException(
                'Adapter factory must be provided. ' .
                'Framework should provide a factory that creates ConnectionInterface from driver objects.'
            );
        };
    }

    /**
     * Get a connection from the pool
     * 
     * @param string $poolName Connection pool name (default: 'default')
     * @return ConnectionInterface|null The connection instance or null on failure
     */
    public function getConnection(string $poolName = 'default'): ?ConnectionInterface
    {
        // Get driver from legacy manager (using reflection or interface)
        // Legacy manager should have getConnection() method
        if (!method_exists($this->legacyManager, 'getConnection')) {
            return null;
        }
        
        /** @var object|null $driver */
        $driver = $this->legacyManager->getConnection($poolName);
        
        if ($driver === null) {
            return null;
        }

        // Check if we already have an adapter for this driver
        if (isset($this->activeConnections[$poolName])) {
            $existing = $this->activeConnections[$poolName];
            $existingDriver = $existing->getConnection();
            if ($existingDriver === $driver) {
                return $existing;
            }
        }

        // Create new adapter using factory (provided by framework)
        $connection = ($this->adapterFactory)($driver);
        $this->activeConnections[$poolName] = $connection;
        
        return $connection;
    }

    /**
     * Release a connection back to the pool
     * 
     * @param ConnectionInterface $connection The connection to release
     * @return void
     */
    public function releaseConnection(ConnectionInterface $connection): void
    {
        $driver = $connection->getConnection();
        
        // Release to legacy manager (if it has releaseConnection method)
        if ($driver !== null && method_exists($this->legacyManager, 'releaseConnection')) {
            $this->legacyManager->releaseConnection($driver);
        }

        // Remove from active connections
        foreach ($this->activeConnections as $poolName => $activeConnection) {
            if ($activeConnection === $connection) {
                unset($this->activeConnections[$poolName]);
                break;
            }
        }

        $connection->releaseConnection($driver);
    }

    /**
     * Get connection pool statistics
     * 
     * @return array<string, mixed> Pool statistics
     */
    public function getPoolStats(): array
    {
        $legacyStats = method_exists($this->legacyManager, 'getPoolStats')
            ? $this->legacyManager->getPoolStats()
            : [];
        
        return [
            'type' => 'ConnectionManagerAdapter',
            'wrapped_manager' => $legacyStats,
            'active_connections' => count($this->activeConnections),
        ];
    }

    /**
     * Get the last error message
     * 
     * @return string|null Error message or null if no error
     */
    public function getError(): ?string
    {
        return method_exists($this->legacyManager, 'getError')
            ? $this->legacyManager->getError()
            : null;
    }

    /**
     * Set an error message
     * 
     * @param string|null $error Error message
     * @param array<string, mixed> $context Additional error context
     * @return void
     */
    public function setError(?string $error, array $context = []): void
    {
        if (method_exists($this->legacyManager, 'setError')) {
            $this->legacyManager->setError($error, $context);
        }
    }

    /**
     * Clear the current error state
     * 
     * @return void
     */
    public function clearError(): void
    {
        if (method_exists($this->legacyManager, 'clearError')) {
            $this->legacyManager->clearError();
        }
    }

    /**
     * Check if the manager is initialized
     * 
     * @return bool True if initialized, false otherwise
     */
    public function isInitialized(): bool
    {
        return method_exists($this->legacyManager, 'isInitialized')
            ? $this->legacyManager->isInitialized()
            : true; // Assume initialized if method doesn't exist
    }
}
