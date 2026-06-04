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
 * The comma token.
 */
final class Comma extends Token
{
    /**
     * Mutate the given state
     */
    public function mutateState(State $state): void
    {
        $state->expectsKey = $state->tree->inObject();
        $state->expectedToken = $state->expectsKey ? Tokens::SCALAR_STRING : Tokens::VALUE_ANY;
    }
}
