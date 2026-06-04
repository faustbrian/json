<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use LogicException;

/**
 * Exception raised when an iterable source yields non-string chunks.
 *
 * The iterable adapter treats every yielded item as an already chunked JSON
 * fragment. Non-string values cannot be tokenized correctly, so the adapter
 * fails immediately when fragment boundaries do not respect that contract.
 */
final class InvalidIterableFragmentException extends LogicException implements JsonParserException
{
    /**
     * Create an exception for iterable fragments that are not strings.
     */
    public static function forStringFragments(): self
    {
        return new self('IterableSource expects string fragments.');
    }
}
