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
 * Exception raised when the PSR-7 message adapter is constructed with a value
 * that is not a PSR-7 message.
 *
 * The adapter depends on the PSR-7 body stream contract to reuse the generic
 * stream-based parsing pipeline. Non-message sources cannot supply that body
 * contract and are therefore rejected immediately.
 */
final class Psr7MessageExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for non-PSR-7 message sources.
     */
    public static function forMessage(): self
    {
        return new self('Psr7Message expects a PSR-7 message.');
    }
}
