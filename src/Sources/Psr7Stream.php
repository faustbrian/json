<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\Psr7StreamExpectedException;
use Psr\Http\Message\StreamInterface;
use Traversable;

use function fopen;
use function in_array;
use function stream_context_create;
use function stream_get_wrappers;
use function stream_wrapper_register;

/**
 * Source adapter for PSR-7 body streams.
 *
 * The adapter registers a lightweight stream wrapper around the PSR-7 stream
 * so it can be consumed through the same resource-based chunk reader used for
 * native PHP resources and files.
 */
final class Psr7Stream extends Source
{
    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        if (!in_array(StreamWrapper::NAME, stream_get_wrappers(), true)) {
            stream_wrapper_register(StreamWrapper::NAME, StreamWrapper::class);
        }

        $stream = fopen(StreamWrapper::NAME.'://stream', 'rb', false, stream_context_create([
            StreamWrapper::NAME => ['stream' => $this->stream()],
        ]));

        return new JsonResource($stream, $this->config);
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return $this->source instanceof StreamInterface;
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): ?int
    {
        return $this->stream()->getSize();
    }

    private function stream(): StreamInterface
    {
        if (!$this->source instanceof StreamInterface) {
            throw Psr7StreamExpectedException::forStream();
        }

        return $this->source;
    }
}
