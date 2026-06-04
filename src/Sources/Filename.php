<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\FilenameExpectedException;
use Traversable;

use function fclose;
use function filesize;
use function fopen;
use function is_file;
use function is_string;

/**
 * Source adapter for JSON stored in a local file path.
 *
 * The adapter opens the path as a binary stream and then delegates actual
 * chunking to `JsonResource`, which keeps filesystem-backed parsing behavior
 * aligned with any other resource-based source.
 */
final class Filename extends Source
{
    /**
     * Retrieve the JSON fragments
     *
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        $handle = fopen($this->filename(), 'rb');

        try {
            yield from new JsonResource($handle, $this->config);
        } finally {
            $handle && fclose($handle);
        }
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return is_string($this->source) && is_file($this->source);
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): ?int
    {
        return filesize($this->filename()) ?: null;
    }

    private function filename(): string
    {
        if (!is_string($this->source)) {
            throw FilenameExpectedException::forStringPath();
        }

        return $this->source;
    }
}
