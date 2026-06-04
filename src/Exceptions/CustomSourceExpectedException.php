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
 * Exception raised when the custom-source adapter is constructed with a value
 * that is not another parser source instance.
 *
 * `CustomSource` exists to wrap a concrete source implementation and forward
 * the parser lifecycle to it. Passing any non-source value is therefore always
 * a caller configuration error rather than malformed JSON input.
 */
final class CustomSourceExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for a custom source wrapper without an inner source.
     */
    public static function forSourceInstance(): self
    {
        return new self('CustomSource expects another Source instance.');
    }
}
