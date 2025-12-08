<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts\Exception;

/**
 * Exception thrown when a transaction operation fails
 *
 * This exception is thrown when:
 * - Transaction cannot be started
 * - Transaction commit fails
 * - Transaction rollback fails
 * - Transaction is in an invalid state
 */
class TransactionException extends ConnectionException
{
}
