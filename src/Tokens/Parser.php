<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Tokens;

use Cline\Json\Decoders\ConfigurableDecoder;
use Cline\Json\Exceptions\SyntaxException;
use Cline\Json\Tokens\CompoundBegin;
use Cline\Json\Tokens\CompoundEnd;
use Cline\Json\Tokens\Token;
use Cline\Json\ValueObjects\Config;
use Cline\Json\ValueObjects\State;
use Generator;
use IteratorAggregate;
use Traversable;

use function is_object;
use function method_exists;

/**
 * The JSON parser.
 *
 * The parser consumes lexer tokens, applies pointer selection rules, and
 * delegates scalar decoding only when a complete value boundary has been
 * reached. That lets it support eager materialization, lazy nested parsers,
 * and selective pointer extraction from the same token stream.
 *
 * @implements IteratorAggregate<int|string, mixed>
 */
final class Parser implements IteratorAggregate
{
    /**
     * Whether the parser is fast-forwarding.
     */
    private bool $isFastForwarding = false;

    /**
     * The decoder handling potential errors.
     */
    private readonly ConfigurableDecoder $decoder;

    /**
     * Instantiate the class.
     *
     * @param Generator<int, Token> $tokens
     */
    public function __construct(
        private readonly Generator $tokens,
        private readonly Config $config,
    ) {
        $this->decoder = new ConfigurableDecoder($config);
    }

    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int|string, mixed>
     */
    public function getIterator(): Traversable
    {
        $state = new State($this->config->pointers, fn (): Parser => new self($this->lazyLoad(), clone $this->config));

        foreach ($this->tokens as $token) {
            if ($this->isFastForwarding) {
                continue;
            }

            if (!$token->matches($state->expectedToken)) {
                throw SyntaxException::unexpectedValue((string) $token);
            }

            $state->mutateByToken($token);

            if (!$token->endsChunk()) {
                continue;
            }

            if ($state->tree->isDeep()) {
                continue;
            }

            if ($state->hasBuffer()) {
                /** @var int|string $key */
                $key = $this->decoder->decode($state->tree->currentKey());
                $value = $this->decoder->decode($state->value());
                $wrapper = $value instanceof self ? ($this->config->wrapper)($value) : $value;

                yield $key => $state->callPointer($wrapper, $key);

                if ($value instanceof self) {
                    $value->fastForward();
                }
            }

            if ($state->canStopParsing()) {
                break;
            }
        }
    }

    /**
     * Retrieve the generator to lazy load the current compound
     *
     * @return Generator<int, Token>
     */
    public function lazyLoad(): Generator
    {
        $depth = 0;

        do {
            yield $token = $this->tokens->current();

            if ($token instanceof CompoundBegin) {
                ++$depth;
            } elseif ($token instanceof CompoundEnd) {
                --$depth;
            }

            if ($depth <= 0) {
                continue;
            }

            $this->tokens->next();
        } while ($depth > 0);
    }

    /**
     * Eager load the current compound into an array
     *
     * @return array<int|string, mixed>
     */
    public function toArray(): array
    {
        $index = 0;
        $array = [];
        $hasWildcards = false;

        foreach ($this as $key => $value) {
            if (isset($array[$index][$key])) {
                ++$index;
                $hasWildcards = true;
            }

            $turnsIntoArray = is_object($value) && method_exists($value, 'toArray');
            $array[$index][$key] = $turnsIntoArray ? $value->toArray() : $value;
        }

        return $hasWildcards || $array === [] ? $array : $array[0];
    }

    /**
     * Fast-forward the parser
     */
    public function fastForward(): void
    {
        if (!$this->tokens->valid()) {
            return;
        }

        $this->isFastForwarding = true;

        foreach ($this as $value) {
            if ($value instanceof self) {
                $value->fastForward();
            } // @codeCoverageIgnore
        }
    }
}
