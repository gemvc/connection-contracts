# Release Notes

## v2.0.0

### Breaking Changes

- **`ConnectionInterface::release(): void`** — Added to `ConnectionInterface` so every connection implementation explicitly defines how an individual connection is released/closed (returning pooled connections back to the pool, or clearing the underlying driver reference and resetting transaction state for non-pooled connections).
- **`ConnectionManagerInterface::releaseConnection(ConnectionInterface $connection, bool $discard = false): void`** — Added the `$discard` parameter to separate healthy recycling (`$discard = false`) from closing/evicting broken connections (`$discard = true`).

### Included Contracts & Exceptions

- **`ConnectionInterface`** — Contract for individual database connections (`getConnection(): ?object`, `release(): void`, `beginTransaction()`, `commit()`, `rollback()`, `inTransaction()`, `getError()`, `setError()`, `clearError()`, `isInitialized()`).
- **`ConnectionManagerInterface`** — Contract for connection pool/lifecycle management (`getConnection(string $poolName = 'default'): ?ConnectionInterface`, `releaseConnection(ConnectionInterface $connection, bool $discard = false): void`, `getPoolStats()`, `getError()`, `setError()`, `clearError()`, `isInitialized()`).
- **Exception hierarchy**: `ConnectionException`, `ConnectionFailedException`, `TransactionException`.

### Requirements & Installation

- **PHP >= 8.2**
- **PHPStan Level 9** compliant (`declare(strict_types=1)`)

```bash
composer require gemvc/connection-contracts:^2.0
```

### Usage Example

```php
use Gemvc\Database\Connection\Contracts\ConnectionInterface;
use Gemvc\Database\Connection\Contracts\ConnectionManagerInterface;

$connection = $manager->getConnection();
if ($connection === null) {
    return;
}

$isBroken = false;
try {
    $driver = $connection->getConnection(); // ?object
    if ($driver instanceof \PDO) {
        $connection->beginTransaction();
        // ... execute queries ...
        $connection->commit();
    }
} catch (\Throwable $e) {
    $isBroken = true;
    if ($connection->inTransaction()) {
        $connection->rollback();
    }
} finally {
    $manager->releaseConnection($connection, $isBroken);
}
```

---

## v1.0.1

- Excluded unit tests and development files from Composer distribution archives (`composer.json` `archive.exclude`) to keep production installs minimal.

## v1.0.0

- Initial stable release of `ConnectionInterface`, `ConnectionManagerInterface`, and the connection exception hierarchy (`ConnectionException`, `ConnectionFailedException`, `TransactionException`).
