<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\ValueObjects\Config;
use IteratorAggregate;
use Traversable;

/**
 * The JSON source.
 *
 * @implements IteratorAggregate<int, string>
 */
abstract class Source implements IteratorAggregate
{
    /**
     * The cached size of the JSON source.
     */
    protected ?int $size = null;

    /**
     * Whether the JSON size has already been calculated.
     * Avoid re-calculations when the size is NULL (not computable).
     */
    protected bool $sizeWasSet = false;

    /**
     * Instantiate the class.
     */
    final public function __construct(
        protected readonly mixed $source,
        protected readonly Config $config = new Config(),
    ) {}

    /**
     * Retrieve the size of the JSON source and cache it
     */
    public function size(): ?int
    {
        if (!$this->sizeWasSet) {
            $this->size = $this->calculateSize();
            $this->sizeWasSet = true;
        }

        return $this->size;
    }

    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    abstract public function getIterator(): Traversable;

    /**
     * Determine whether the JSON source can be handled
     */
    abstract public function matches(): bool;

    /**
     * Retrieve the calculated size of the JSON source
     */
    abstract protected function calculateSize(): ?int;
}
