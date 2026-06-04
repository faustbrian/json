<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Concerns;

use Cline\Json\Exceptions\GuzzleRequiredException;
use GuzzleHttp\Client;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;

use function class_exists;

/**
 * Shared transport helpers for sources that must resolve remote JSON through
 * Guzzle before tokenization can begin.
 *
 * Endpoint and request-based sources only differ in how they build the
 * outgoing HTTP request. Once Guzzle is available, both source families use
 * the same client-resolution and response-fetching workflow defined here.
 */
trait GuzzleAware
{
    /**
     * Fail fast when a transport-backed source is used without Guzzle.
     */
    protected function requireGuzzle(): void
    {
        if (!$this->guzzleIsInstalled()) {
            throw GuzzleRequiredException::forHttpSource();
        }
    }

    /**
     * Determine whether Guzzle is installed
     */
    protected function guzzleIsInstalled(): bool
    {
        return class_exists(Client::class);
    }

    /**
     * Fetch JSON directly from a URL-like endpoint source.
     */
    protected function getJson(UriInterface|string $url): ResponseInterface
    {
        return $this->guzzle()->get($url, [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Retrieve the Guzzle client
     *
     * @codeCoverageIgnore
     */
    protected function guzzle(): Client
    {
        return new Client();
    }

    /**
     * Send a prebuilt PSR-7 request through Guzzle and return the response.
     */
    protected function sendRequest(RequestInterface $request): ResponseInterface
    {
        return $this->guzzle()->sendRequest($request);
    }
}
