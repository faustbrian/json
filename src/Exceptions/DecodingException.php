<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use Cline\Json\Decoders\DecodedValue;
use Exception;

/**
 * Exception raised when the configured decoder cannot turn a buffered JSON
 * fragment into a PHP value.
 *
 * The parser buffers scalar tokens until a chunk boundary is complete and then
 * delegates decoding to the configured decoder. When that decoder fails, the
 * parser wraps the captured error context in this exception so callers can
 * inspect the raw fragment, the decoder error code, and any underlying
 * throwable before deciding whether to rethrow, patch, or recover.
 */
final class DecodingException extends Exception implements JsonParserException
{
    /**
     * @param DecodedValue $decoded Failed decoder payload with error context.
     */
    private function __construct(
        public readonly DecodedValue $decoded,
    ) {
        parent::__construct('Decoding error: '.$decoded->error, (int) $decoded->code);
    }

    /**
     * Create an exception for a decoder failure captured during parsing.
     */
    public static function fromDecodedValue(DecodedValue $decoded): self
    {
        return new self($decoded);
    }
}
