<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Decoders;

use Cline\Json\Tokens\Parser;
use Cline\Json\ValueObjects\Config;

use function is_string;

/**
 * The configurable decoder.
 * @psalm-immutable
 */
final readonly class ConfigurableDecoder
{
    /**
     * Instantiate the class.
     */
    public function __construct(
        private Config $config,
    ) {}

    /**
     * Decode the given value.
     */
    public function decode(Parser|string|int $value): mixed
    {
        if (!is_string($value)) {
            return $value;
        }

        $decoded = $this->config->decoder->decode($value);

        if (!$decoded->succeeded) {
            ($this->config->onDecodingError)($decoded);
        }

        return $decoded->value;
    }
}
