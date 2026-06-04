<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Tokens;

/**
 * The tokenizer.
 */
final class Tokenizer
{
    /**
     * The singleton instance.
     */
    private static self $instance;

    /**
     * The map of token instances by type.
     *
     * @var array<int, Token>
     */
    private array $tokensMap = [];

    /**
     * Instantiate the class.
     */
    private function __construct()
    {
        $this->setTokensMap();
    }

    /**
     * Retrieve the singleton instance
     */
    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    /**
     * Turn the given value into a token
     */
    public function toToken(string $value): Token
    {
        $type = Tokens::TYPES[$value[0]];

        return $this->tokensMap[$type]->setValue($value);
    }

    /**
     * Set the tokens map
     */
    private function setTokensMap(): void
    {
        $instances = [];

        foreach (Tokens::MAP as $type => $class) {
            $this->tokensMap[$type] = $instances[$class] ??= new $class();
        }
    }
}
