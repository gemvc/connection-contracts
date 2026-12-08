# Compatibility Analysis: Legacy `DatabaseManagerInterface` vs `connection-contracts` v2.0

> **Status (v2.0.0):** The migration from the legacy `DatabaseManagerInterface` is **complete**. `gemvc/connection-contracts: ^2.0` is now implemented directly by `gemvc/connection-pdo: ^2.0`, `gemvc/connection-openswoole: ^2.0`, and `gemvc/library` (5.19.0+). The sections below are preserved as historical architectural rationale for why `ConnectionManagerInterface` and `ConnectionInterface` were separated.

## Historical Context

### Legacy Interface (`DatabaseManagerInterface`)
```php
interface DatabaseManagerInterface {
    public function getConnection(string $poolName = 'default'): ?\PDO;  // Returns PDO directly
    public function beginTransaction(string $poolName = 'default'): bool;  // On Manager
    // ...
}
```

### Current Contracts (`ConnectionManagerInterface` + `ConnectionInterface`, v2.0)
```php
interface ConnectionManagerInterface {
    public function getConnection(string $poolName = 'default'): ?ConnectionInterface;  // Returns ConnectionInterface
    public function releaseConnection(ConnectionInterface $connection, bool $discard = false): void;
    // NO transaction methods (SRP/DIP)
}

interface ConnectionInterface {
    public function getConnection(): ?object;  // Returns ?object (not ?\PDO)
    public function release(): void;           // Release/close connection instance
    public function beginTransaction(): bool;  // On Connection
    // ...
}
```

## Compatibility Issues

### ❌ **NOT Directly Compatible**

**Key Differences:**

1. **Return Type Mismatch:**
   - Old: `getConnection()` → `?\PDO`
   - New: `getConnection()` → `?ConnectionInterface` (Manager) or `?object` (Connection)

2. **Transaction Location:**
   - Old: Transactions on Manager
   - New: Transactions on Connection (architectural correction #2)

3. **Method Signatures:**
   - Old: `beginTransaction(string $poolName = 'default')`
   - New: `beginTransaction()` (no poolName parameter)

## Current Code Status

### ✅ **Current Code Still Works**

- Current implementations (`SimplePdoDatabaseManager`, etc.) still implement old `DatabaseManagerInterface`
- Current code (`UniversalQueryExecuter`, etc.) still uses old interface
- **No breaking changes** - old code continues working

### ⚠️ **New Contracts Are Separate**

- New contracts exist in separate namespace
- They don't conflict with old code
- But they're not being used yet

## What Needs to Happen

### Option 1: Adapter Pattern (Recommended for Backward Compatibility)

Create an adapter that implements old `DatabaseManagerInterface` using new contracts:

```php
class DatabaseManagerAdapter implements DatabaseManagerInterface {
    private ConnectionManagerInterface $connectionManager;
    
    public function getConnection(string $poolName = 'default'): ?\PDO {
        $connection = $this->connectionManager->getConnection($poolName);
        if ($connection === null) {
            return null;
        }
        
        $driver = $connection->getConnection();
        if ($driver instanceof \PDO) {
            return $driver;
        }
        return null;
    }
    
    public function beginTransaction(string $poolName = 'default'): bool {
        $connection = $this->connectionManager->getConnection($poolName);
        if ($connection === null) {
            return false;
        }
        return $connection->beginTransaction();  // Delegate to Connection
    }
    // ... other methods
}
```

**Benefits:**
- ✅ Zero breaking changes
- ✅ Old code continues working
- ✅ New code can use new contracts
- ✅ Gradual migration path

### Option 2: Dual Implementation

Make implementations implement both interfaces:

```php
class SimplePdoDatabaseManager implements DatabaseManagerInterface, ConnectionManagerInterface {
    // Implement both interfaces
}
```

**Drawbacks:**
- ⚠️ Complex implementation
- ⚠️ Method signature conflicts
- ⚠️ Not recommended

### Option 3: Gradual Migration

1. Keep old interface working
2. Create new implementations using new contracts
3. Gradually migrate code to use new contracts
4. Remove old interface later

## Test Status

### Current Tests

- ✅ Package tests pass (new contracts work correctly)
- ✅ Integration test passes (new contracts can be used)
- ✅ Framework tests pass (old code still works)

### What's Missing

- ⚠️ Adapter implementation
- ⚠️ Tests for adapter
- ⚠️ Integration of new contracts into framework

## Recommendation

**Create the adapter first** to ensure:
1. ✅ Old code continues working
2. ✅ New contracts can be used
3. ✅ Zero breaking changes
4. ✅ Gradual migration path

Then gradually migrate code to use new contracts directly.

---

## Answer to Your Question

**"Can new contracts be used without problems in current code?"**

**Short Answer:** ❌ **Not directly** - they need an adapter

**Long Answer:**
- ✅ New contracts exist and work correctly
- ✅ They don't conflict with old code
- ❌ They're not compatible with current method signatures
- ✅ **Solution:** Create adapter for backward compatibility
- ✅ Then all tests will pass

**Next Step:** Create `DatabaseManagerAdapter` to bridge old and new interfaces.
