<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\LaravelClientResponseExpectedException;
use Illuminate\Http\Client\Response;
use Traversable;

/**
 * Source adapter for Laravel HTTP client responses that already contain a JSON
 * body.
 *
 * The adapter converts Laravel's wrapper back to a PSR-7 response so the
 * parser can reuse the same stream-based chunking path as other message
 * sources.
 */
final class LaravelClientResponse extends Source
{
    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        return new Psr7Message($this->response()->toPsrResponse(), $this->config);
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return $this->source instanceof Response;
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): ?int
    {
        return $this->response()->toPsrResponse()->getBody()->getSize();
    }

    private function response(): Response
    {
        if (!$this->source instanceof Response) {
            throw LaravelClientResponseExpectedException::forIlluminateResponse();
        }

        return $this->source;
    }
}
