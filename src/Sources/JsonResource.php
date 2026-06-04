<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Traversable;

use function feof;
use function fread;
use function fstat;
use function is_resource;
use function is_string;

/**
 * The resource source.
 *
 * @property resource $source
 */
final class JsonResource extends Source
{
    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        while (!feof($this->source)) {
            if (!is_string($chunk = fread($this->source, $this->config->bytes))) {
                continue;
            }

            yield $chunk;
        }
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return is_resource($this->source);
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): ?int
    {
        $stats = fstat($this->source);
        $size = $stats['size'] ?? null;

        return $size ?: null;
    }
}
