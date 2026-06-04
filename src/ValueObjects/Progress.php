<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\ValueObjects;

use function number_format;

/**
 * The parsing progress.
 */
final class Progress
{
    /**
     * The current progress.
     */
    private int $current = 0;

    /**
     * The total possible progress.
     */
    private ?int $total = null;

    /**
     * Set the current progress
     */
    public function setCurrent(int $current): self
    {
        $this->current = $current;

        return $this;
    }

    /**
     * Retrieve the current progress
     */
    public function current(): int
    {
        return $this->current;
    }

    /**
     * Set the total possible progress
     */
    public function setTotal(?int $total): self
    {
        $this->total ??= $total;

        return $this;
    }

    /**
     * Retrieve the total possible progress
     */
    public function total(): ?int
    {
        return $this->total;
    }

    /**
     * Retrieve the formatted percentage of the progress
     */
    public function format(): ?string
    {
        return null === ($percentage = $this->percentage()) ? null : number_format($percentage, 1).'%';
    }

    /**
     * Retrieve the percentage of the progress
     */
    public function percentage(): ?float
    {
        return null === ($fraction = $this->fraction()) ? null : $fraction * 100;
    }

    /**
     * Retrieve the fraction of the progress
     */
    public function fraction(): ?float
    {
        return $this->total ? $this->current / $this->total : null;
    }
}
