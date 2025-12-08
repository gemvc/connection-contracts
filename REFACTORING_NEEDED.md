# Refactoring Needed for Connection Contracts Package

## Issues Found

### ❌ **ConnectionManagerFactory.php**
**Problem:** Depends on framework code
- Line 7: `use Gemvc\Database\DatabaseManagerFactory;` - Framework class
- Line 29: `DatabaseManagerFactory::getManager()` - Framework dependency

**Solution:** Use dependency injection

### ❌ **ConnectionManagerAdapter.php**
**Problem:** Multiple framework dependencies
- Line 7: `use Gemvc\Database\DatabaseManagerInterface;` - Framework interface
- Line 60: `new PdoConnectionAdapter($pdo)` - Framework-specific adapter

**Solution:** Use interfaces and factory pattern

### ❌ **composer.json**
**Problem:** Autoload doesn't include new namespaces
- Only `Contracts\` namespace is autoloaded
- Missing `factory\` and `adapter\` namespaces

**Solution:** Update autoload configuration

---

## Refactoring Plan

### 1. Refactor ConnectionManagerFactory

**Current (has framework dependency):**
```php
public static function create(): ConnectionManagerInterface
{
    $oldManager = DatabaseManagerFactory::getManager();  // ❌ Framework dependency
    return new ConnectionManagerAdapter($oldManager);
}
```

**Refactored (dependency injection):**
```php
public static function create(?object $oldManager = null): ConnectionManagerInterface
{
    if ($oldManager === null) {
        throw new \RuntimeException('Manager must be provided');
    }
    return new ConnectionManagerAdapter($oldManager);
}
```

**OR better - use interface:**
```php
// Create interface for old manager
interface LegacyManagerInterface {
    public function getConnection(string $poolName = 'default'): ?object;
    // ... other methods
}

public static function create(LegacyManagerInterface $oldManager): ConnectionManagerInterface
{
    return new ConnectionManagerAdapter($oldManager);
}
```

---

### 2. Refactor ConnectionManagerAdapter

**Current (has framework dependencies):**
```php
use Gemvc\Database\DatabaseManagerInterface;  // ❌ Framework
$connection = new PdoConnectionAdapter($pdo);  // ❌ Framework-specific
```

**Refactored (use factory/callback):**
```php
class ConnectionManagerAdapter implements ConnectionManagerInterface
{
    private object $oldManager;  // Use object instead of specific interface
    private \Closure $connectionAdapterFactory;  // Factory for creating adapters
    
    public function __construct(
        object $oldManager,
        ?\Closure $adapterFactory = null
    ) {
        $this->oldManager = $oldManager;
        $this->connectionAdapterFactory = $adapterFactory ?? 
            fn($driver) => $this->createDefaultAdapter($driver);
    }
    
    private function createDefaultAdapter(object $driver): ConnectionInterface
    {
        // Try to detect and create appropriate adapter
        // Or throw exception requiring factory
        throw new \RuntimeException('Adapter factory must be provided');
    }
}
```

---

### 3. Update composer.json

**Current:**
```json
"autoload": {
    "psr-4": {
        "Gemvc\\Database\\Connection\\Contracts\\": "src/Gemvc/Database/Connection/Contracts/"
    }
}
```

**Updated:**
```json
"autoload": {
    "psr-4": {
        "Gemvc\\Database\\Connection\\Contracts\\": "src/Gemvc/Database/Connection/Contracts/",
        "Gemvc\\Database\\Connection\\": "src/Gemvc/Database/Connection/"
    }
}
```

---

## Recommended Approach

### Option 1: Abstract Factory Pattern (Best)

**Contracts Package:**
- Define factory interface
- Define adapter interface (if needed)
- Keep implementations framework-agnostic

**Framework:**
- Provides concrete implementations
- Implements factory interface

### Option 2: Dependency Injection (Simpler)

**Contracts Package:**
- Factory accepts manager as parameter
- Adapter accepts manager and adapter factory as parameters
- No hard dependencies

---

## Next Steps

1. ✅ Refactor `ConnectionManagerFactory` to accept manager parameter
2. ✅ Refactor `ConnectionManagerAdapter` to use factory pattern for adapters
3. ✅ Update `composer.json` autoload
4. ✅ Update framework code to pass dependencies
5. ✅ Test everything works
