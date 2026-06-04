<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use Exception;

/**
 * Exception raised when an HTTP-backed source is used without the optional
 * Guzzle dependency being installed.
 *
 * Endpoint and request-based sources rely on Guzzle to materialize a PSR-7
 * response stream before the parser can continue. This exception keeps that
 * failure explicit so packages can detect a missing transport dependency
 * instead of receiving a lower-level class-not-found error later in execution.
 */
final class GuzzleRequiredException extends Exception implements JsonParserException
{
    /**
     * Prevent direct construction outside factory methods.
     */
    private function __construct()
    {
        parent::__construct('Guzzle is required to load JSON from endpoints');
    }

    /**
     * Create an exception for endpoint and request sources without Guzzle.
     */
    public static function forHttpSource(): self
    {
        return new self();
    }
}
