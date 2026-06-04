<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Pointers;

use Cline\Json\Exceptions\InvalidPointerException;
use Cline\Json\ValueObjects\Tree;
use Closure;
use Stringable;

use function array_map;
use function array_search;
use function array_slice;
use function count;
use function explode;
use function is_int;
use function preg_match;
use function str_replace;

/**
 * The JSON pointer.
 */
final class Pointer implements Stringable
{
    /**
     * Whether the pointer was found.
     */
    public bool $wasFound = false;

    /**
     * The reference tokens.
     *
     * @var array<string>
     */
    public readonly array $referenceTokens;

    /**
     * The pointer depth.
     */
    public readonly int $depth;

    /**
     * Instantiate the class.
     */
    public function __construct(
        private readonly string $pointer,
        public readonly bool $isLazy = false,
        private readonly ?Closure $callback = null,
    ) {
        $this->referenceTokens = $this->toReferenceTokens();
        $this->depth = count($this->referenceTokens);
    }

    /**
     * Retrieve the underlying JSON pointer
     */
    public function __toString(): string
    {
        return $this->pointer;
    }

    /**
     * Call the pointer callback
     */
    public function call(mixed $value, mixed &$key): mixed
    {
        if ($this->callback === null) {
            return $value;
        }

        return ($this->callback)($value, $key) ?? $value;
    }

    /**
     * Determine whether the reference token at the given depth matches the provided key
     */
    public function depthMatchesKey(int $depth, string|int $key): bool
    {
        $referenceToken = $this->referenceTokens[$depth] ?? null;

        return $referenceToken === (string) $key
            || (is_int($key) && $referenceToken === '-');
    }

    /**
     * Determine whether the pointer matches the given tree
     */
    public function matchesTree(Tree $tree): bool
    {
        if ($this->referenceTokens == []) {
            return true;
        }

        if ($this->referenceTokens == $tree->original()) {
            return true;
        }

        return $this->referenceTokens == $tree->wildcarded();
    }

    /**
     * Determine whether the pointer includes the given tree
     */
    public function includesTree(Tree $tree): bool
    {
        if ($this->pointer === '') {
            return true;
        }

        return is_int($firstNest = array_search('-', $this->referenceTokens, true))
            && array_slice($this->referenceTokens, 0, $firstNest) === array_slice($tree->original(), 0, $firstNest);
    }

    /**
     * Turn the JSON pointer into reference tokens
     *
     * @return array<string>
     */
    private function toReferenceTokens(): array
    {
        if (preg_match('#^(?:/(?:(?:[^/~])|(?:~[01]))*)*$#', $this->pointer) === 0) {
            throw InvalidPointerException::forPointer($this->pointer);
        }

        $tokens = explode('/', $this->pointer);
        $referenceTokens = array_map(fn (string $token): string => str_replace(['~1', '~0'], ['/', '~'], $token), $tokens);

        return array_slice($referenceTokens, 1);
    }
}
