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
 * The scalar string token.
 */
final class ScalarString extends Token
{
    /**
     * Whether this token is an object key.
     */
    private bool $isKey = false;

    /**
     * Mutate the given state
     */
    public function mutateState(State $state): void
    {
        if ($this->isKey = $state->expectsKey) {
            $state->expectsKey = false;
            $state->expectedToken = Tokens::COLON;

            return;
        }

        $state->expectedToken = $state->tree->inObject() ? Tokens::AFTER_OBJECT_VALUE : Tokens::AFTER_ARRAY_VALUE;
    }

    /**
     * Determine whether this token ends a JSON chunk
     */
    #[Override()]
    public function endsChunk(): bool
    {
        return !$this->isKey;
    }
}
