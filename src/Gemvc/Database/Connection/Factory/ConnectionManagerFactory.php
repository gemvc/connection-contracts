<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection;

use Gemvc\Database\Connection\Contracts\ConnectionManagerInterface;

/**
 * Connection Manager Factory
 * 
 * Factory for creating ConnectionManagerInterface instances.
 * This is a framework-agnostic factory that accepts a legacy manager
 * and wraps it in an adapter to provide the new ConnectionManagerInterface.
 * 
 * **Usage:**
 * Framework provides the legacy manager, factory wraps it:
 * ```php
 * $oldManager = DatabaseManagerFactory::getManager(); // Framework code
 * $newManager = ConnectionManagerFactory::create($oldManager);
 * ```
 */
class ConnectionManagerFactory
{
    /**
     * Create a connection manager using new contracts
     * 
     * This factory wraps a legacy manager (from framework) to provide
     * the new ConnectionManagerInterface while maintaining compatibility.
     * 
     * @param object $legacyManager The legacy manager instance (from framework)
     * @param \Closure|null $adapterFactory Optional factory for creating connection adapters
     * @return ConnectionManagerInterface The connection manager instance
     */
    public static function create(
        object $legacyManager,
        ?\Closure $adapterFactory = null
    ): ConnectionManagerInterface {
        // Wrap legacy manager in adapter
        return new ConnectionManagerAdapter($legacyManager, $adapterFactory);
    }
}
