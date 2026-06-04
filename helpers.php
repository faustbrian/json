<?php

declare(strict_types=1);

namespace Cline\Json;

/**
 * Parse the given source of JSON
 */
function parseJson(mixed $source): JsonParser
{
    return new JsonParser($source);
}
