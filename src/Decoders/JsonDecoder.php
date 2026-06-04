<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Decoders;

use Throwable;

use const JSON_THROW_ON_ERROR;

use function json_decode;

/**
 * The decoder using the built-in JSON decoder.
 */
final class JsonDecoder extends AbstractDecoder
{
    /**
     * Instantiate the class.
     *
     * @param int<1, max> $depth
     */
    public function __construct(
        private readonly bool $decodesToArray = true,
        private readonly int $depth = 512,
    ) {}

    /**
     * Retrieve the decoded value of the given JSON
     *
     * @throws Throwable
     */
    protected function decodeJson(string $json): mixed
    {
        return json_decode($json, $this->decodesToArray, $this->depth, JSON_THROW_ON_ERROR);
    }
}
