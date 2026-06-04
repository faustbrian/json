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
 * The token that ends compound data (JSON arrays or objects).
 */
final class CompoundEnd extends Token
{
    /**
     * Mutate the given state
     */
    public function mutateState(State $state): void
    {
        $state->tree->emerge();

        $state->expectedToken = $state->tree->inObject() ? Tokens::AFTER_OBJECT_VALUE : Tokens::AFTER_ARRAY_VALUE;
    }

    /**
     * Determine whether this token ends a JSON chunk
     */
    #[Override()]
    public function endsChunk(): bool
    {
        return true;
    }
}
