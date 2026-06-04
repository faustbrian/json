<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Tokens;

use Cline\Json\ValueObjects\State;
use Override;

/**
 * The token that begins compound data (JSON arrays or objects).
 */
final class CompoundBegin extends Token
{
    /**
     * Whether this compound should be lazy loaded.
     */
    public bool $shouldLazyLoad = false;

    /**
     * Mutate the given state
     */
    public function mutateState(State $state): void
    {
        if ($this->shouldLazyLoad = $this->shouldLazyLoad && $state->tree->depth() >= 0) {
            $state->expectedToken = $state->tree->inObject() ? Tokens::AFTER_OBJECT_VALUE : Tokens::AFTER_ARRAY_VALUE;

            return;
        }

        $state->expectsKey = $this->value === '{';
        $beginsObject = $this->value === '{';
        $state->expectedToken = $beginsObject ? Tokens::AFTER_OBJECT_BEGIN : Tokens::AFTER_ARRAY_BEGIN;
        $state->tree->deepen($beginsObject);
    }

    /**
     * Set the token value
     */
    #[Override()]
    public function setValue(string $value): static
    {
        $this->shouldLazyLoad = false;

        return parent::setValue($value);
    }

    /**
     * Determine whether this token ends a JSON chunk
     */
    #[Override()]
    public function endsChunk(): bool
    {
        return $this->shouldLazyLoad;
    }
}
