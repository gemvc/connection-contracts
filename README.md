# gemvc/connection-contracts

Database connection contracts for GEMVC framework.

## Package Information

- **Package Name:** `gemvc/connection-contracts`
- **Namespace:** `Gemvc\Database\Connection\Contracts\`
- **Type:** Contracts/Interfaces only (no implementation)

## Purpose

This package defines the contracts (interfaces) for database connection management across different drivers (PDO, Swoole/Hyperf, MongoDB, etc.).

## Contents

### Interfaces

- `ConnectionInterface` - Contract for individual database connections
- `ConnectionManagerInterface` - Contract for connection pool/manager

### Exceptions

- `ConnectionException` - Base exception for connection errors
- `ConnectionFailedException` - Connection failure exception
- `TransactionException` - Transaction-related exception

## Installation

```bash
composer require gemvc/connection-contracts:^2.0
```

## Usage

```php
use Gemvc\Database\Connection\Contracts\ConnectionInterface;
use Gemvc\Database\Connection\Contracts\ConnectionManagerInterface;

// Get connection from manager
$manager = /* ... */;
$connection = $manager->getConnection();

if ($connection === null) {
    // Handle connection failure
    return;
}

// Get underlying driver object
$driver = $connection->getConnection(); // Returns ?object

// Type check for specific driver (required for PHPStan Level 9)
if ($driver instanceof \PDO) {
    // Use PDO methods
    $stmt = $driver->prepare('SELECT * FROM users');
} elseif ($driver instanceof \MongoDB\Client) {
    // Use MongoDB methods
    $collection = $driver->selectDatabase('mydb')->selectCollection('users');
}

// Transactions (on connection, not manager)
$connection->beginTransaction();
// ... do work ...
$connection->commit();

// Release connection back to pool/cache (pass discard: true if broken)
$manager->releaseConnection($connection);
```

## Key Design Decisions

### Return Type: `?object`

The `ConnectionInterface::getConnection()` method returns `?object` (not `mixed`) for:
- Better type safety
- PHPStan Level 9 compliance
- Future extensibility (supports PDO, MongoDB, etc.)

### Transaction Methods

Transaction methods (`beginTransaction`, `commit`, `rollback`, `inTransaction`) are defined in `ConnectionInterface`, NOT in `ConnectionManagerInterface`.

**Rationale:** Single Responsibility Principle (SRP) and Dependency Inversion Principle (DIP)
- Manager manages pool lifecycle
- Connection executes operations

### Release vs Discard Semantics

- `ConnectionManagerInterface::releaseConnection(ConnectionInterface $connection, bool $discard = false): void` separates healthy recycling (`$discard = false`) from closing/evicting broken connections (`$discard = true`).
- `ConnectionInterface::release(): void` releases or closes an individual connection instance (returning pooled connections to the pool, or clearing the underlying driver reference and resetting transaction state for non-pooled connections).

## Requirements

- PHP >= 8.2

## Status

✅ **Stable** - Version 2.0.0

This package is production-ready and follows SOLID principles with PHPStan Level 9 compliance.

## Architecture

This package implements a clean separation of concerns:

- **ConnectionManagerInterface**: Manages connection pool lifecycle (get/release connections)
- **ConnectionInterface**: Handles connection operations (queries, transactions)
- **Exceptions**: Comprehensive exception hierarchy for error handling

This design follows:
- **Single Responsibility Principle (SRP)**: Manager handles pools, Connection handles operations
- **Dependency Inversion Principle (DIP)**: Depend on abstractions, not concretions

## Contributing

Contributions are welcome! Please ensure all code:
- Passes PHPStan Level 9 analysis
- Includes unit and integration tests
- Follows PSR-12 coding standards

## License

MIT License - see LICENSE file for details

---

**[GEMVC: PHP framework built for Microservices](https://www.gemvc.de)**
