<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Exceptions;

use Throwable;

/**
 * Marker interface for domain exceptions emitted by this package.
 *
 * Consumers can catch this interface to distinguish parser-level failures from
 * transport, framework, or generic PHP runtime exceptions while still
 * preserving the original exception hierarchy of each concrete failure.
 */
interface JsonParserException extends Throwable {}
