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
 * Exception raised when the Laravel client request adapter is given something
 * other than an Illuminate HTTP client request.
 *
 * The adapter depends on Laravel's request wrapper to materialize a PSR-7
 * request for Guzzle. Without that exact contract, the adapter cannot bridge
 * the request into the parser's endpoint workflow safely.
 */
final class LaravelClientRequestExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for invalid Laravel HTTP client request sources.
     */
    public static function forIlluminateRequest(): self
    {
        return new self('LaravelClientRequest expects an Illuminate client request.');
    }
}
