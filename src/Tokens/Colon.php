<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Tokens;

use Cline\Json\ValueObjects\State;

/**
 * The colon token.
 */
final class Colon extends Token
{
    /**
     * Mutate the given state
     */
    public function mutateState(State $state): void
    {
        $state->expectedToken = Tokens::VALUE_ANY;
    }
}
