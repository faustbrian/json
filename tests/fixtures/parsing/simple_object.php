<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

return [
    'int' => 1,
    'empty_string' => '',
    'string' => 'foo',
    'escaped_string' => '"bar"',
    '"escaped_key"' => 'baz',
    'unicode' => 'hej då',
    'float' => 3.14,
    'bool' => false,
    'null' => null,
    'empty_array' => [],
    'empty_object' => [],
    '' => 0,
    'a/b' => 1,
    'c%d' => 2,
    'e^f' => 3,
    'g|h' => 4,
    'i\\j' => 5,
    'k"l' => 6,
    ' ' => 7,
    'm~n' => 8,
];
