<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\InvalidIterableFragmentException;
use Cline\Json\Exceptions\IterableSourceExpectedException;
use Traversable;

use function count;
use function is_array;
use function is_iterable;
use function is_string;
use function iterator_count;

/**
 * Source adapter for callers that already own a stream of JSON chunks.
 *
 * This is the lightest-weight adapter because it skips filesystem and HTTP
 * abstraction entirely and trusts the caller to yield the JSON payload in
 * string fragments ready for tokenization.
 */
final class IterableSource extends Source
{
    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        foreach ($this->iterableSource() as $value) {
            if (!is_string($value)) {
                throw InvalidIterableFragmentException::forStringFragments();
            }

            yield $value;
        }
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return is_iterable($this->source) && !$this->source instanceof Source;
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): int
    {
        $source = $this->iterableSource();

        return is_array($source) ? count($source) : iterator_count(clone $source);
    }

    /**
     * @return array<mixed, mixed>|Traversable<mixed, mixed>
     */
    private function iterableSource(): array|Traversable
    {
        if (is_array($this->source)) {
            return $this->source;
        }

        if ($this->source instanceof Traversable) {
            return $this->source;
        }

        throw IterableSourceExpectedException::forIterableSource();
    }
}
