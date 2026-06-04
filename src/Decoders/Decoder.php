<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Decoders;

/**
 * The JSON decoder interface.
 */
interface Decoder
{
    /**
     * Decode the given JSON.
     */
    public function decode(string $json): DecodedValue;
}
