<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use Exception;

use function sprintf;

/**
 * Exception raised when the token stream violates JSON syntax expectations.
 *
 * Both the lexer and parser use this exception to surface malformed input. The
 * initial exception describes the unexpected token, and parser lifecycle code
 * may later append the byte position so callers can report precise diagnostics
 * back to operators or upstream systems.
 */
final class SyntaxException extends Exception implements JsonParserException
{
    /**
     * The error position.
     */
    public ?int $position = null;

    /**
     * @param string $value Unexpected token or character encountered.
     */
    private function __construct(
        public readonly string $value,
    ) {
        parent::__construct(sprintf("Syntax error: unexpected '%s'", $value));
    }

    /**
     * Create an exception for an unexpected token or character.
     */
    public static function unexpectedValue(string $value): self
    {
        return new self($value);
    }

    /**
     * Attach the byte offset where the syntax failure was detected.
     */
    public function setPosition(int $position): self
    {
        $this->position = $position;
        $this->message .= ' at position '.$position;

        return $this;
    }
}
