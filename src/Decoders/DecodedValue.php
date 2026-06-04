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
 * The decoded value.
 */
final class DecodedValue
{
    /**
     * Instantiate the class.
     */
    private function __construct(
        public bool $succeeded,
        public mixed $value = null,
        public ?string $error = null,
        public ?int $code = null,
        public ?Throwable $exception = null,
        public ?string $json = null,
    ) {}

    /**
     * Retrieve a successfully decoded value
     */
    public static function succeeded(mixed $value): self
    {
        return new self(true, $value);
    }

    /**
     * Retrieve a value failed to be decoded
     */
    public static function failed(Throwable $e, string $json): self
    {
        return new self(false, null, $e->getMessage(), $e->getCode(), $e, $json);
    }
}
