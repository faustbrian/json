<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Decoders;

use Throwable;

use function simdjson_decode;

/**
 * The decoder using the simdjson extension.
 */
final class SimdjsonDecoder extends AbstractDecoder
{
    /**
     * Instantiate the class.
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
        return simdjson_decode($json, $this->decodesToArray, $this->depth);
    }
}
