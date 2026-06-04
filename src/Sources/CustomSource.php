<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\CustomSourceExpectedException;
use Traversable;

/**
 * Source adapter that reuses an already constructed source implementation.
 *
 * This allows callers to inject a preconfigured source instance while still
 * flowing through the parser's normal source-resolution entrypoint.
 */
final class CustomSource extends Source
{
    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        yield from $this->innerSource();
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return $this->source instanceof Source;
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): ?int
    {
        return $this->innerSource()->size();
    }

    private function innerSource(): Source
    {
        if (!$this->source instanceof Source) {
            throw CustomSourceExpectedException::forSourceInstance();
        }

        return $this->source;
    }
}
