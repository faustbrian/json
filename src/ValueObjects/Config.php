<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\ValueObjects;

use Cline\Json\Decoders\DecodedValue;
use Cline\Json\Decoders\Decoder;
use Cline\Json\Decoders\JsonDecoder;
use Cline\Json\Decoders\SimdjsonDecoder;
use Cline\Json\Exceptions\DecodingException;
use Cline\Json\Exceptions\SyntaxException;
use Cline\Json\Pointers\Pointer;
use Cline\Json\Pointers\Pointers;
use Cline\Json\Tokens\Parser;
use Closure;

use function extension_loaded;

/**
 * Mutable parser configuration shared across the lexer, parser, and nested
 * lazy-parser instances.
 *
 * This object captures the decoder strategy, pointer registry, chunk-size
 * policy, and error-handling callbacks that shape how one parser instance and
 * its lazily spawned child parsers behave. Cloning the configuration is part
 * of the lazy-pointer lifecycle, so the clone behavior intentionally resets
 * pointer state while preserving the broader parser policy.
 */
final class Config
{
    /**
     * The JSON decoder.
     */
    public Decoder $decoder;

    /**
     * The JSON pointers.
     */
    public Pointers $pointers;

    /**
     * The number of bytes to read in each chunk.
     *
     * @var int<1, max>
     */
    public int $bytes = 1_024 * 8;

    /**
     * The callback to run during a decoding error.
     */
    public Closure $onDecodingError;

    /**
     * The callback to run during a syntax error.
     */
    public Closure $onSyntaxError;

    /**
     * The callback to run for wrapping the parser.
     */
    public Closure $wrapper;

    /**
     * Bootstrap the parser with default decoder, pointer, and callback policy.
     */
    public function __construct()
    {
        $this->decoder = extension_loaded('simdjson') ? new SimdjsonDecoder() : new JsonDecoder();
        $this->pointers = new Pointers();
        $this->onDecodingError = fn (DecodedValue $decoded) => throw DecodingException::fromDecodedValue($decoded);
        $this->onSyntaxError = fn (SyntaxException $e) => throw $e;
        $this->wrapper = fn (Parser $parser): Parser => $parser;
    }

    /**
     * Reset pointer state for a lazily spawned parser while preserving policy.
     */
    public function __clone(): void
    {
        $this->pointers = new Pointers();
        $this->pointers->add(
            new Pointer('', true),
        );
    }
}
