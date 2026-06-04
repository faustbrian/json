<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\UnsupportedSourceException;
use Generator;
use Traversable;

/**
 * Source resolver that probes every built-in source adapter until one matches
 * the provided input.
 *
 * `JsonParser` always enters through this adapter so callers can pass raw
 * strings, paths, resources, iterables, HTTP abstractions, or custom sources
 * without deciding which concrete source implementation to instantiate first.
 */
final class AnySource extends Source
{
    /**
     * The supported sources.
     *
     * @var array<class-string<Source>>
     */
    private array $supportedSources = [
        CustomSource::class,
        Endpoint::class,
        Filename::class,
        IterableSource::class,
        Json::class,
        JsonResource::class,
        LaravelClientResponse::class,
        Psr7Message::class,
        Psr7Request::class,
        Psr7Stream::class,
    ];

    /**
     * The matching source.
     */
    private ?Source $matchingSource = null;

    /**
     * Retrieve the JSON fragments
     *
     * @throws UnsupportedSourceException
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        return $this->matchingSource();
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        return true;
    }

    /**
     * Retrieve the calculated size of the JSON source
     */
    protected function calculateSize(): ?int
    {
        return $this->matchingSource()->size();
    }

    /**
     * Retrieve the matching source
     *
     * @throws UnsupportedSourceException
     */
    private function matchingSource(): Source
    {
        if ($this->matchingSource instanceof Source) {
            return $this->matchingSource;
        }

        foreach ($this->sources() as $source) {
            if ($source->matches()) {
                return $this->matchingSource = $source;
            }
        }

        throw UnsupportedSourceException::forSource($this->source);
    }

    /**
     * Retrieve all available sources
     *
     * @return Generator<int, Source>
     */
    private function sources(): Generator
    {
        foreach ($this->supportedSources as $source) {
            yield new $source($this->source, $this->config);
        }
    }
}
