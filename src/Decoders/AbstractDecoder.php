<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Decoders;

use Throwable;

/**
 * The abstract implementation of a JSON decoder.
 */
abstract class AbstractDecoder implements Decoder
{
    /**
     * Decode the given JSON.
     */
    public function decode(string $json): DecodedValue
    {
        try {
            $value = $this->decodeJson($json);
        } catch (Throwable $throwable) {
            return DecodedValue::failed($throwable, $json);
        }

        return DecodedValue::succeeded($value);
    }

    /**
     * Retrieve the decoded value of the given JSON
     *
     * @throws Throwable
     */
    abstract protected function decodeJson(string $json): mixed;
}
