<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\ValueObjects;

use Cline\Json\Pointers\Pointers;
use Cline\Json\Tokens\CompoundBegin;
use Cline\Json\Tokens\Parser;
use Cline\Json\Tokens\Token;
use Cline\Json\Tokens\Tokens;
use Closure;

/**
 * The JSON parsing state.
 */
final class State
{
    /**
     * Whether an object key is expected.
     */
    public bool $expectsKey = false;

    /**
     * The expected token.
     */
    public int $expectedToken = Tokens::COMPOUND_BEGIN;

    /**
     * The JSON tree.
     */
    public readonly Tree $tree;

    /**
     * The JSON buffer.
     */
    private Parser|string $buffer = '';

    /**
     * Instantiate the class.
     *
     * @param Closure():Parser $lazyLoad
     */
    public function __construct(
        private readonly Pointers $pointers,
        private readonly Closure $lazyLoad,
    ) {
        $this->tree = new Tree($pointers);
    }

    /**
     * Determine whether the parser can stop parsing
     */
    public function canStopParsing(): bool
    {
        return $this->pointers->wereFoundInTree($this->tree);
    }

    /**
     * Call the current pointer callback
     */
    public function callPointer(mixed $value, mixed &$key): mixed
    {
        return $this->pointers->matching()->call($value, $key);
    }

    /**
     * Mutate state depending on the given token
     */
    public function mutateByToken(Token $token): void
    {
        $this->tree->traverseToken($token, $this->expectsKey);

        if ($this->tree->isMatched() && ((!$this->expectsKey && $token->isValue()) || $this->tree->isDeep())) {
            $pointer = $this->pointers->markAsFound();

            if ($token instanceof CompoundBegin && $pointer->isLazy) {
                $this->buffer = ($this->lazyLoad)();
                $token->shouldLazyLoad = true;
            } elseif (!$this->buffer instanceof Parser) {
                $this->buffer .= $token;
            }
        }

        $token->mutateState($this);
    }

    /**
     * Determine whether the buffer contains tokens
     */
    public function hasBuffer(): bool
    {
        return $this->buffer !== '';
    }

    /**
     * Retrieve the value from the buffer and reset it
     */
    public function value(): Parser|string
    {
        $buffer = $this->buffer;

        $this->buffer = '';

        return $buffer;
    }
}
