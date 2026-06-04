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
 * Exception raised when the iterable adapter is asked to wrap a value that is
 * neither an array nor a traversable source.
 *
 * `IterableSource` can count and stream iterable fragments, but it cannot
 * recover from scalars or opaque objects because they do not expose a repeatable
 * chunk sequence for the lexer.
 */
final class IterableSourceExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for non-iterable sources passed to IterableSource.
     */
    public static function forIterableSource(): self
    {
        return new self('IterableSource expects an iterable source.');
    }
}
