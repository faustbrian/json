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
 * Exception raised when the PSR-7 request adapter is given something other
 * than a PSR-7 request instance.
 *
 * Request-backed sources rely on forwarding the request to Guzzle so the
 * resulting response body can be streamed into the parser. A non-request value
 * cannot participate in that transport pipeline.
 */
final class Psr7RequestExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for non-PSR-7 request sources.
     */
    public static function forRequest(): self
    {
        return new self('Psr7Request expects a PSR-7 request.');
    }
}
