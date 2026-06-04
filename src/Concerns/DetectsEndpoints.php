<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Concerns;

use function in_array;
use function is_array;
use function parse_url;

/**
 * The trait to detect endpoints.
 */
trait DetectsEndpoints
{
    /**
     * Determine whether the given value points to an endpoint
     */
    protected function isEndpoint(string $value): bool
    {
        return is_array($url = parse_url($value))
            && in_array($url['scheme'] ?? null, ['http', 'https'], true)
            && isset($url['host']);
    }
}
