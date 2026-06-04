<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Concerns\DetectsEndpoints;
use Cline\Json\Exceptions\JsonSourceExpectedException;
use Traversable;

use function is_file;
use function is_string;
use function strlen;
use function substr;

/**
 * Source adapter for already materialized JSON strings.
 *
 * This adapter performs byte-based chunking directly against the in-memory
 * string, which makes it the baseline path for parser benchmarks that start
 * from a JSON payload already loaded into PHP memory.
 */
final class Json extends Source
{
    use DetectsEndpoints;

    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        for ($i = 0; $i < $this->size(); $i += $this->config->bytes) {
            yield substr($this->json(), $i, $this->config->bytes);
        }
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return is_string($this->source) && !is_file($this->source) && !$this->isEndpoint($this->source);
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): int
    {
        return strlen($this->json());
    }

    private function json(): string
    {
        if (!is_string($this->source)) {
            throw JsonSourceExpectedException::forJsonString();
        }

        return $this->source;
    }
}
