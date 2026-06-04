<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use Exception;

use function sprintf;

/**
 * Exception raised when a supplied JSON pointer does not conform to RFC 6901
 * token syntax.
 *
 * Pointer parsing happens before traversal begins so the parser can reject
 * malformed pointer configuration early, rather than partially traversing the
 * document with an ambiguous or impossible pointer path.
 */
final class InvalidPointerException extends Exception implements JsonParserException
{
    /**
     * @param string $pointer Invalid pointer string supplied by the caller.
     */
    private function __construct(
        public readonly string $pointer,
    ) {
        parent::__construct(sprintf('The string [%s] is not a valid JSON pointer', $pointer));
    }

    /**
     * Create an exception for a malformed JSON pointer string.
     */
    public static function forPointer(string $pointer): self
    {
        return new self($pointer);
    }
}
