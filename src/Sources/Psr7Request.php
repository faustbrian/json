<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Sources;

use Cline\Json\Exceptions\Psr7RequestExpectedException;
use Override;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Source adapter for PSR-7 requests that must be executed before parsing.
 *
 * This is the transport-agnostic request path used by both direct PSR-7
 * requests and Laravel client requests once they have been converted to the
 * PSR-7 contract.
 */
class Psr7Request extends Endpoint
{
    /**
     * Determine whether the JSON source can be handled
     */
    #[Override()]
    public function matches(): bool
    {
        return $this->source instanceof RequestInterface;
    }

    /**
     * Retrieve the fetched HTTP response
     */
    #[Override()]
    protected function fetchResponse(): ResponseInterface
    {
        return $this->sendRequest($this->request());
    }

    private function request(): RequestInterface
    {
        if (!$this->source instanceof RequestInterface) {
            throw Psr7RequestExpectedException::forRequest();
        }

        return $this->source;
    }
}
