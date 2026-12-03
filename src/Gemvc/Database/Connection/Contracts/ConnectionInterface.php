<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts;

/**
 * Connection Interface
 *
 * Defines the contract for database connections across different drivers.
 * Uses ?object return type for better type safety and future extensibility
 * (supports PDO, MongoDB\Client, etc.).
 *
 * **Architectural Principle:**
 * - Connection is responsible for executing operations (queries, transactions)
 * - Transaction methods belong here (not in ConnectionManagerInterface)
 * - This ensures Single Responsibility Principle (SRP)
 */
interface ConnectionInterface
{
    /**
     * Get the underlying database connection object
     *
     * Returns the actual driver instance (PDO, MongoDB\Client, etc.)
     * Returns null if connection is not available or failed.
     *
     * **Type Safety:**
     * - Uses `?object` return type (not `mixed`) for PHPStan Level 9 compliance
     * - Consumers must use `instanceof` to determine specific driver type
     * - Example: `if ($driver instanceof \PDO) { ... }`
     *
     * @return object|null The database connection object or null on failure
     */
    public function getConnection(): ?object;

    /**
     * Release or close this connection instance
     *
     * For pooled connections (e.g. OpenSwoole/Hyperf), returns the underlying
     * connection back to the pool. For non-pooled connections (e.g. PDO),
     * clears the underlying driver reference and resets transaction state.
     *
     * @return void
     */
    public function release(): void;

    /**
     * Begin a database transaction
     *
     * Starts a transaction on this specific connection instance.
     * Transaction methods operate on the connection, not the manager.
     *
     * @return bool True on success, false on failure
     */
    public function beginTransaction(): bool;

    /**
     * Commit the current transaction
     *
     * Commits the transaction on this specific connection instance.
     *
     * @return bool True on success, false on failure
     */
    public function commit(): bool;

    /**
     * Rollback the current transaction
     *
     * Rolls back the transaction on this specific connection instance.
     *
     * @return bool True on success, false on failure
     */
    public function rollback(): bool;

    /**
     * Check if currently in a transaction
     *
     * @return bool True if in transaction, false otherwise
     */
    public function inTransaction(): bool;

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
     * Check if the connection is initialized
     *
     * @return bool True if initialized, false otherwise
     */
    public function isInitialized(): bool;
}
