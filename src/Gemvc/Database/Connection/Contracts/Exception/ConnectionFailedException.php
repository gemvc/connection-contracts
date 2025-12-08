<?php

declare(strict_types=1);

namespace Gemvc\Database\Connection\Contracts\Exception;

/**
 * Exception thrown when a database connection fails
 *
 * This exception is thrown when:
 * - Connection cannot be established
 * - Connection credentials are invalid
 * - Database server is unreachable
 */
class ConnectionFailedException extends ConnectionException
{
}
