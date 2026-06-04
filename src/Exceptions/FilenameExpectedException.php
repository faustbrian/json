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
 * Exception raised when the filename adapter receives a non-string source.
 *
 * The filename adapter only works with filesystem paths because it opens the
 * path as a binary stream and delegates chunking to `JsonResource`. Any other
 * source type would break that contract before parsing even begins.
 */
final class FilenameExpectedException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for a filename source that is not a string path.
     */
    public static function forStringPath(): self
    {
        return new self('Filename expects a string source.');
    }
}
