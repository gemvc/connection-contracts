<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts;

/**
 * Connection Manager Interface
 *
 * Defines the contract for managing database connection pools/lifecycle.
 *
 * **Architectural Principle (SRP/DIP):**
 * - Manager is responsible ONLY for connection lifecycle (get/release)
 * - Transaction methods are NOT here (they belong to ConnectionInterface)
 * - This separation ensures Single Responsibility Principle (SRP)
 * - This separation ensures Dependency Inversion Principle (DIP)
 *
 * **Backward Compatibility:**
 * - Old DatabaseManagerInterface with transactions will be maintained via adapter
 * - Adapter pattern allows gradual migration without breaking changes
 */
interface ConnectionManagerInterface
{
    /**
     * Get a connection from the pool
     *
     * @param string $poolName Connection pool name (default: 'default')
     * @return ConnectionInterface|null The connection instance or null on failure
     */
    public function getConnection(string $poolName = 'default'): ?ConnectionInterface;

    /**
     * Release a connection back to the pool/cache, or discard it if broken
     *
     * - When `$discard` is `false` (default), healthy connections are recycled:
     *   pooled managers return them to the pool, and caching managers keep them
     *   cached for reuse within the request.
     * - When `$discard` is `true`, broken/unusable connections are closed and
     *   evicted instead of being recycled.
     *
     * @param ConnectionInterface $connection The connection to release
     * @param bool $discard True to close/evict a broken connection instead of recycling it
     * @return void
     */
    public function releaseConnection(ConnectionInterface $connection, bool $discard = false): void;

    /**
     * Get connection pool statistics
     *
     * @return array<string, mixed> Pool statistics (active connections, pool size, etc.)
     */
    public function getPoolStats(): array;

    /**
     * Get the last error message
     *
     * @return string|null Error message or null if no error
     */
    public function getError(): ?string;

    /**
     * Set an error message
     *
     * @param string|null $error Error message
     * @param array<string, mixed> $context Additional error context
     * @return void
     */
    public function setError(?string $error, array $context = []): void;

    /**
     * Clear the current error state
     *
     * @return void
     */
    public function clearError(): void;

    /**
     * Check if the manager is initialized
     *
     * @return bool True if initialized, false otherwise
     */
    public function isInitialized(): bool;
}
