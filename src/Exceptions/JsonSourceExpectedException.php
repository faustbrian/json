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
 * Exception raised when the raw JSON-string adapter receives a non-string
 * source value.
 *
 * This adapter operates on already materialized JSON text. Passing anything
 * else would make byte-based chunking semantics ambiguous, so the parser
 * rejects the source before iteration starts.
 */
final class JsonSourceExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for non-string JSON text sources.
     */
    public static function forJsonString(): self
    {
        return new self('Json expects a string source.');
    }
}
