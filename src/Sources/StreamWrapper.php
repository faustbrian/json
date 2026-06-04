<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Psr\Http\Message\StreamInterface;

use function is_array;
use function stream_context_get_options;

/**
 * The JSON stream wrapper.
 *
 * @codeCoverageIgnore
 * @phpcs:disable PSR1.Methods.CamelCapsMethodName.NotCamelCaps
 */
final class StreamWrapper
{
    /**
     * The name of the stream wrapper.
     */
    public const string NAME = 'cerbero-json-parser';

    /**
     * The stream context.
     *
     * @var resource
     */
    public mixed $context;

    private ?StreamInterface $stream = null;

    /**
     * Open the stream
     *
     * @param mixed $opened_path
     *
     * @scrutinizer ignore-unused
     */
    public function stream_open(string $path, string $mode, int $options, $opened_path): bool
    {
        $options = stream_context_get_options($this->context);

        $stream = null;

        if (isset($options[self::NAME]) && is_array($options[self::NAME])) {
            $stream = $options[self::NAME]['stream'] ?? null;
        }

        $this->stream = $stream instanceof StreamInterface ? $stream : null;

        return $this->stream instanceof StreamInterface && $this->stream->isReadable();
    }

    /**
     * Determine whether the pointer is at the end of the stream
     */
    public function stream_eof(): bool
    {
        return $this->stream?->eof() ?? true;
    }

    /**
     * Read from the stream
     */
    public function stream_read(int $count): string
    {
        return $this->stream?->read($count) ?? '';
    }
}
