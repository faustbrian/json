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
 * Exception raised when the Laravel client response adapter is given something
 * other than an Illuminate HTTP client response.
 *
 * This adapter converts Laravel's response wrapper back into a PSR-7 response
 * stream. Any other value would break that conversion path and should be
 * treated as invalid caller configuration.
 */
final class LaravelClientResponseExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for invalid Laravel HTTP client response sources.
     */
    public static function forIlluminateResponse(): self
    {
        return new self('LaravelClientResponse expects an Illuminate response.');
    }
}
