<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use LogicException;

/**
 * Exception raised when the PSR-7 stream adapter is given a value that does
 * not implement the PSR-7 stream contract.
 *
 * The adapter wraps the provided stream in a registered stream wrapper and
 * then reuses the normal resource-based chunk reader. That bridge only works
 * for objects that expose the expected PSR-7 stream operations.
 */
final class Psr7StreamExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for non-PSR-7 stream sources.
     */
    public static function forStream(): self
    {
        return new self('Psr7Stream expects a PSR-7 stream.');
    }
}
