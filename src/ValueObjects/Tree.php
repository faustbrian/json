<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\ValueObjects;

use Cline\Json\Pointers\Pointers;
use Cline\Json\Tokens\Token;

use function array_splice;
use function count;
use function is_int;
use function is_string;
use function mb_substr;
use function sprintf;

/**
 * The JSON tree.
 */
final class Tree
{
    /**
     * The original JSON tree.
     *
     * @var array<int, int|string>
     */
    private array $original = [];

    /**
     * The wildcarded JSON tree.
     *
     * @var array<int, int|string>
     */
    private array $wildcarded = [];

    /**
     * Whether a depth is within an object.
     *
     * @var array<int, bool>
     */
    private array $inObjectByDepth = [];

    /**
     * The JSON tree depth.
     */
    private int $depth = -1;

    /**
     * Instantiate the class.
     */
    public function __construct(
        private readonly Pointers $pointers,
    ) {}

    /**
     * Retrieve the original JSON tree
     *
     * @return array<int, int|string>
     */
    public function original(): array
    {
        return $this->original;
    }

    /**
     * Retrieve the wildcarded JSON tree
     *
     * @return array<int, int|string>
     */
    public function wildcarded(): array
    {
        return $this->wildcarded;
    }

    /**
     * Determine whether the current depth is within an object
     */
    public function inObject(): bool
    {
        return $this->inObjectByDepth[$this->depth] ?? false;
    }

    /**
     * Retrieve the JSON tree depth
     */
    public function depth(): int
    {
        return $this->depth;
    }

    /**
     * Increase the tree depth by entering an object or an array
     */
    public function deepen(bool $inObject): void
    {
        ++$this->depth;
        $this->inObjectByDepth[$this->depth] = $inObject;
    }

    /**
     * Decrease the tree depth
     */
    public function emerge(): void
    {
        --$this->depth;
    }

    /**
     * Determine whether the tree is deep
     */
    public function isDeep(): bool
    {
        $pointer = $this->pointers->matching();

        return (string) $pointer === '' ? $this->depth > 0 : $this->depth >= $pointer->depth;
    }

    /**
     * Traverse the given token
     */
    public function traverseToken(Token $token, bool $expectsKey): void
    {
        $pointer = $this->pointers->matching();

        if ((string) $pointer !== '' && $this->depth >= $pointer->depth) {
            return;
        }

        if ($expectsKey) {
            $this->traverseKey((string) $token);
        } elseif ($token->isValue() && !$this->inObject()) {
            $this->traverseArray();
        }
    }

    /**
     * Determine whether the tree is matched by the JSON pointer
     */
    public function isMatched(): bool
    {
        return $this->depth >= 0 && $this->pointers->matching()->matchesTree($this);
    }

    /**
     * Traverse the given object key
     */
    public function traverseKey(string $key): void
    {
        $trimmedKey = mb_substr($key, 1, -1);

        $this->original[$this->depth] = $trimmedKey;
        $this->wildcarded[$this->depth] = $trimmedKey;

        if (count($this->original) > $offset = $this->depth + 1) {
            array_splice($this->original, $offset);
            array_splice($this->wildcarded, $offset);
            array_splice($this->inObjectByDepth, $offset);
        }

        $this->pointers->matchTree($this);
    }

    /**
     * Traverse an array
     */
    public function traverseArray(): void
    {
        $index = $this->original[$this->depth] ?? null;
        $this->original[$this->depth] = $index = is_int($index) ? $index + 1 : 0;

        if (count($this->original) > $offset = $this->depth + 1) {
            array_splice($this->original, $offset);
            array_splice($this->inObjectByDepth, $offset);
        }

        $referenceTokens = $this->pointers->matchTree($this)->referenceTokens;
        $this->wildcarded[$this->depth] = ($referenceTokens[$this->depth] ?? null) === '-' ? '-' : $index;

        if (count($this->wildcarded) <= $offset) {
            return;
        }

        array_splice($this->wildcarded, $offset);
    }

    /**
     * Retrieve the current key
     */
    public function currentKey(): string|int
    {
        $key = $this->original[$this->depth];

        return is_string($key) ? sprintf('"%s"', $key) : $key;
    }
}
