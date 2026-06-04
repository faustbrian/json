<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\LaravelClientRequestExpectedException;
use Illuminate\Http\Client\Request;
use Override;
use Psr\Http\Message\ResponseInterface;

/**
 * Source adapter for Laravel HTTP client requests that should be executed and
 * parsed as JSON responses.
 *
 * This bridges Laravel's client request abstraction into the PSR-7 request
 * workflow used by the endpoint source family, allowing parser users in Laravel
 * applications to reuse already configured request instances.
 */
class LaravelClientRequest extends Psr7Request
{
    /**
     * Determine whether the JSON source can be handled
     */
    #[Override()]
    public function matches(): bool
    {
        return $this->source instanceof Request;
    }

    /**
     * Retrieve the fetched HTTP response
     */
    #[Override()]
    protected function fetchResponse(): ResponseInterface
    {
        return $this->sendRequest($this->request()->toPsrRequest());
    }

    private function request(): Request
    {
        if (!$this->source instanceof Request) {
            throw LaravelClientRequestExpectedException::forIlluminateRequest();
        }

        return $this->source;
    }
}
