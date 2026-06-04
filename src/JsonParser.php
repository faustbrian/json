<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json;

use Cline\Json\Decoders\DecodedValue;
use Cline\Json\Decoders\Decoder;
use Cline\Json\Exceptions\SyntaxException;
use Cline\Json\Pointers\Pointer;
use Cline\Json\Sources\AnySource;
use Cline\Json\Tokens\Lexer;
use Cline\Json\Tokens\Parser;
use Cline\Json\ValueObjects\Config;
use Cline\Json\ValueObjects\Progress;
use Closure;
use IteratorAggregate;
use Traversable;

use function is_callable;

/**
 * The JSON parser entry-point.
 *
 * @implements IteratorAggregate<int|string, mixed>
 * @psalm-immutable
 */
final readonly class JsonParser implements IteratorAggregate
{
    /**
     * The configuration.
     */
    private Config $config;

    /**
     * The lexer.
     */
    private Lexer $lexer;

    /**
     * The parser.
     */
    private Parser $parser;

    /**
     * Instantiate the class.
     */
    public function __construct(mixed $source)
    {
        $this->config = new Config();
        $this->lexer = new Lexer(
            new AnySource($source, $this->config),
        );
        $this->parser = new Parser($this->lexer->getIterator(), $this->config);
    }

    /**
     * Instantiate the class statically
     */
    public static function parse(mixed $source): self
    {
        return new self($source);
    }

    /**
     * Retrieve the lazily iterable JSON
     *
     * @return Traversable<int|string, mixed>
     */
    public function getIterator(): Traversable
    {
        try {
            yield from $this->parser;
        } catch (SyntaxException $syntaxException) {
            $syntaxException->setPosition($this->lexer->position());
            ($this->config->onSyntaxError)($syntaxException);
        }
    }

    /**
     * Set the JSON pointers
     *
     * @param array<string, Closure>|array<string> $pointers
     */
    public function pointers(array $pointers): self
    {
        foreach ($pointers as $pointer => $callback) {
            $callback instanceof Closure ? $this->pointer($pointer, $callback) : $this->pointer($callback);
        }

        return $this;
    }

    /**
     * Set a JSON pointer
     */
    public function pointer(string $pointer, ?Closure $callback = null): self
    {
        $this->config->pointers->add(
            new Pointer($pointer, false, $callback),
        );

        return $this;
    }

    /**
     * Set the lazy JSON pointers
     *
     * @param array<string, Closure>|array<string> $pointers
     */
    public function lazyPointers(array $pointers): self
    {
        foreach ($pointers as $pointer => $callback) {
            $callback instanceof Closure ? $this->lazyPointer($pointer, $callback) : $this->lazyPointer($callback);
        }

        return $this;
    }

    /**
     * Set a lazy JSON pointer
     */
    public function lazyPointer(string $pointer, ?Closure $callback = null): self
    {
        $this->config->pointers->add(
            new Pointer($pointer, true, $callback),
        );

        return $this;
    }

    /**
     * Set a lazy JSON pointer for the whole JSON
     */
    public function lazy(): self
    {
        return $this->lazyPointer('');
    }

    /**
     * Traverse the JSON one key and value at a time
     */
    public function traverse(?Closure $callback = null): void
    {
        foreach ($this as $key => $value) {
            if (!$callback instanceof Closure) {
                continue;
            }

            $callback($value, $key, $this);
        }
    }

    /**
     * Eager load the JSON into an array
     *
     * @return array<int|string, mixed>
     */
    public function toArray(): array
    {
        return $this->parser->toArray();
    }

    /**
     * Set the JSON decoder
     */
    public function decoder(Decoder $decoder): self
    {
        $this->config->decoder = $decoder;

        return $this;
    }

    /**
     * Retrieve the parsing progress
     */
    public function progress(): Progress
    {
        return $this->lexer->progress();
    }

    /**
     * The number of bytes to read in each chunk
     *
     * @param int<1, max> $bytes
     */
    public function bytes(int $bytes): self
    {
        $this->config->bytes = $bytes;

        return $this;
    }

    /**
     * Set the patch to apply during a decoding error
     */
    public function patchDecodingError(mixed $patch = null): self
    {
        return $this->onDecodingError(function (DecodedValue $decoded) use ($patch): void {
            $decoded->value = is_callable($patch) ? $patch($decoded) : $patch;
        });
    }

    /**
     * Set the logic to run during a decoding error
     */
    public function onDecodingError(Closure $callback): self
    {
        $this->config->onDecodingError = $callback;

        return $this;
    }

    /**
     * Set the logic to run during a syntax error
     */
    public function onSyntaxError(Closure $callback): self
    {
        $this->config->onSyntaxError = $callback;

        return $this;
    }

    /**
     * Set the logic to run for wrapping the parser
     */
    public function wrap(Closure $callback): self
    {
        $this->config->wrapper = $callback;

        return $this;
    }
}
