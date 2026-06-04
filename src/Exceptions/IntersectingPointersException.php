<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use Cline\Json\Pointers\Pointer;
use Exception;

use function sprintf;

/**
 * Exception raised when two configured JSON pointers overlap in a way that
 * would make streamed extraction ambiguous.
 *
 * The parser treats intersecting pointers as a configuration error because one
 * pointer would subsume or compete with another during traversal. Failing fast
 * here preserves predictable pointer resolution rules for both eager and lazy
 * parsing modes.
 */
final class IntersectingPointersException extends Exception implements JsonParserException
{
    /**
     * @param Pointer $pointer1 Existing pointer already registered.
     * @param Pointer $pointer2 New pointer that intersects the existing one.
     */
    private function __construct(
        public readonly Pointer $pointer1,
        public readonly Pointer $pointer2,
    ) {
        parent::__construct(sprintf('The pointers [%s] and [%s] are intersecting', $pointer1, $pointer2));
    }

    /**
     * Create an exception for two pointers that cannot coexist safely.
     */
    public static function forPointers(Pointer $pointer1, Pointer $pointer2): self
    {
        return new self($pointer1, $pointer2);
    }
}
