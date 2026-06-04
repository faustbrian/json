<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Tokens;

use Cline\Json\Exceptions\SyntaxException;
use Cline\Json\Sources\Source;
use Cline\Json\Tokens\Token;
use Cline\Json\Tokens\Tokenizer;
use Cline\Json\Tokens\Tokens;
use Cline\Json\ValueObjects\Progress;
use Generator;
use IteratorAggregate;
use Traversable;

use function strlen;

/**
 * Streaming lexer that tokenizes chunked JSON input one byte at a time.
 *
 * The lexer keeps track of string-escape state so chunk boundaries can be
 * processed without materializing the full document. It emits parser tokens
 * lazily and records byte progress for downstream error reporting and
 * monitoring.
 *
 * @implements IteratorAggregate<int, Token>
 */
final class Lexer implements IteratorAggregate
{
    /**
     * The current position.
     */
    private int $position = 0;

    /**
     * The parsing progress.
     */
    private readonly Progress $progress;

    /**
     * Instantiate the class.
     */
    public function __construct(
        private readonly Source $source,
    ) {
        $this->progress = new Progress();
    }

    /**
     * Retrieve the JSON fragments
     *
     * @return Generator<int, Token>
     */
    public function getIterator(): Traversable
    {
        $buffer = '';
        $inString = false;
        $isEscaping = false;
        $tokenizer = Tokenizer::instance();

        foreach ($this->source as $chunk) {
            for ($i = 0, $size = strlen($chunk); $i < $size; $i++, $this->position++) {
                $character = $chunk[$i];
                $inString = ($character === '"') !== $inString || $isEscaping;
                $isEscaping = $character === '\\' && !$isEscaping;

                if ($inString || !isset(Tokens::BOUNDARIES[$character])) {
                    if ($buffer === '' && !isset(Tokens::TYPES[$character])) {
                        throw SyntaxException::unexpectedValue($character);
                    }

                    $buffer .= $character;

                    continue;
                }

                if ($buffer !== '') {
                    yield $tokenizer->toToken($buffer);
                    $buffer = '';
                }

                if (!isset(Tokens::DELIMITERS[$character])) {
                    continue;
                }

                yield $tokenizer->toToken($character);
            }
        }
    }

    /**
     * Retrieve the current position
     */
    public function position(): int
    {
        return $this->position;
    }

    /**
     * Retrieve the parsing progress
     */
    public function progress(): Progress
    {
        return $this->progress->setCurrent($this->position)->setTotal($this->source->size());
    }
}
