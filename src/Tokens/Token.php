<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Tokens;

use Cline\Json\ValueObjects\State;
use Stringable;

/**
 * The abstract implementation of a token.
 */
abstract class Token implements Stringable
{
    /**
     * The token value.
     */
    protected string $value;

    /**
     * Retrieve the underlying token value
     */
    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * Determine whether this token matches the given type
     */
    public function matches(int $type): bool
    {
        return (Tokens::TYPES[$this->value[0]] & $type) !== 0;
    }

    /**
     * Set the token value
     */
    public function setValue(string $value): static
    {
        $this->value = $value;

        return $this;
    }

    /**
     * Determine whether the token is a value
     */
    public function isValue(): bool
    {
        return (Tokens::TYPES[$this->value[0]] | Tokens::VALUE_ANY) === Tokens::VALUE_ANY;
    }

    /**
     * Determine whether this token ends a JSON chunk
     */
    public function endsChunk(): bool
    {
        return false;
    }

    /**
     * Mutate the given state
     */
    abstract public function mutateState(State $state): void;
}
