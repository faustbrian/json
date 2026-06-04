<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\Psr7MessageExpectedException;
use Psr\Http\Message\MessageInterface;
use Psr\Http\Message\RequestInterface;
use Traversable;

/**
 * Source adapter for PSR-7 messages that already expose a body stream.
 *
 * Response messages flow through this adapter after transport resolution so
 * the parser can reuse the `Psr7Stream` implementation regardless of whether
 * the body originated from Guzzle, Laravel, or a manually created message.
 */
final class Psr7Message extends Source
{
    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        return new Psr7Stream($this->message()->getBody(), $this->config);
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return $this->source instanceof MessageInterface && !$this->source instanceof RequestInterface;
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): ?int
    {
        return $this->message()->getBody()->getSize();
    }

    private function message(): MessageInterface
    {
        if (!$this->source instanceof MessageInterface) {
            throw Psr7MessageExpectedException::forMessage();
        }

        return $this->source;
    }
}
