<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use Exception;

/**
 * Exception raised when none of the registered source adapters can interpret
 * the provided input.
 *
 * `AnySource` probes each supported adapter in order and resolves the first
 * source that claims the payload. When no adapter matches, this exception
 * preserves the original source value so callers can inspect what was rejected
 * and decide whether to add a custom adapter or normalize the input first.
 */
final class UnsupportedSourceException extends Exception implements JsonParserException
{
    /**
     * @param mixed $source Original unsupported source value.
     */
    private function __construct(
        public readonly mixed $source,
    ) {
        parent::__construct('Unable to load JSON from the provided source');
    }

    /**
     * Create an exception for a source value no adapter could handle.
     */
    public static function forSource(mixed $source): self
    {
        return new self($source);
    }
}
