<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Concerns\DetectsEndpoints;
use Cline\Json\Concerns\GuzzleAware;
use Cline\Json\Exceptions\GuzzleRequiredException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;
use Traversable;

use function is_string;

/**
 * The endpoint source.
 *
 * @property string|UriInterface $source
 */
class Endpoint extends Source
{
    use DetectsEndpoints;
    use GuzzleAware;

    /**
     * The endpoint response.
     */
    protected ?ResponseInterface $response = null;

    /**
     * Retrieve the JSON fragments
     *
     * @throws GuzzleRequiredException
     * @return Traversable<int, string>
     */
    public function getIterator(): Traversable
    {
        return new Psr7Message($this->response(), $this->config);
    }

    /**
     * Determine whether the JSON source can be handled
     */
    public function matches(): bool
    {
        /** @phpstan-ignore-next-line */
        return (is_string($this->source) || $this->source instanceof UriInterface) && $this->isEndpoint($this->source);
    }

    /**
     * Retrieve the calculated size of the JSON source
     *
     * @throws GuzzleRequiredException
     */
    protected function calculateSize(): ?int
    {
        return $this->response()->getBody()->getSize();
    }

    /**
     * Retrieve the endpoint response
     *
     * @throws GuzzleRequiredException
     */
    protected function response(): ResponseInterface
    {
        $this->requireGuzzle();

        return $this->response ??= $this->fetchResponse();
    }

    /**
     * Retrieve the fetched HTTP response
     */
    protected function fetchResponse(): ResponseInterface
    {
        return $this->getJson($this->source);
    }
}
