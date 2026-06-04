<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json\Tokens;

/**
 * The tokens related information.
 */
final class Tokens
{
    public const int SCALAR_CONST = 1 << 0;

    public const int SCALAR_STRING = 1 << 1;

    public const int OBJECT_BEGIN = 1 << 2;

    public const int OBJECT_END = 1 << 3;

    public const int ARRAY_BEGIN = 1 << 4;

    public const int ARRAY_END = 1 << 5;

    public const int COMMA = 1 << 6;

    public const int COLON = 1 << 7;

    public const mixed COMPOUND_BEGIN = self::OBJECT_BEGIN | self::ARRAY_BEGIN;

    public const mixed COMPOUND_END = self::OBJECT_END | self::ARRAY_END;

    public const mixed VALUE_SCALAR = self::SCALAR_CONST | self::SCALAR_STRING;

    public const mixed VALUE_ANY = self::COMPOUND_BEGIN | self::VALUE_SCALAR;

    public const mixed AFTER_ARRAY_BEGIN = self::VALUE_ANY | self::ARRAY_END;

    public const mixed AFTER_ARRAY_VALUE = self::COMMA | self::ARRAY_END;

    public const mixed AFTER_OBJECT_BEGIN = self::SCALAR_STRING | self::OBJECT_END;

    public const mixed AFTER_OBJECT_VALUE = self::COMMA | self::OBJECT_END;

    /**
     * The token types.
     */
    public const array TYPES = [
        'n' => self::SCALAR_CONST,
        't' => self::SCALAR_CONST,
        'f' => self::SCALAR_CONST,
        '-' => self::SCALAR_CONST,
        '0' => self::SCALAR_CONST,
        '1' => self::SCALAR_CONST,
        '2' => self::SCALAR_CONST,
        '3' => self::SCALAR_CONST,
        '4' => self::SCALAR_CONST,
        '5' => self::SCALAR_CONST,
        '6' => self::SCALAR_CONST,
        '7' => self::SCALAR_CONST,
        '8' => self::SCALAR_CONST,
        '9' => self::SCALAR_CONST,
        '"' => self::SCALAR_STRING,
        '{' => self::OBJECT_BEGIN,
        '}' => self::OBJECT_END,
        '[' => self::ARRAY_BEGIN,
        ']' => self::ARRAY_END,
        ',' => self::COMMA,
        ':' => self::COLON,
    ];

    /**
     * The token boundaries.
     */
    public const array BOUNDARIES = [
        '{' => true,
        '}' => true,
        '[' => true,
        ']' => true,
        ',' => true,
        ':' => true,
        ' ' => true,
        "\n" => true,
        "\r" => true,
        "\t" => true,
        "\xEF" => true,
        "\xBB" => true,
        "\xBF" => true,
    ];

    /**
     * The structural boundaries.
     */
    public const array DELIMITERS = [
        '{' => true,
        '}' => true,
        '[' => true,
        ']' => true,
        ',' => true,
        ':' => true,
    ];

    /**
     * The tokens class map.
     */
    public const array MAP = [
        self::COMMA => Comma::class,
        self::OBJECT_BEGIN => CompoundBegin::class,
        self::ARRAY_BEGIN => CompoundBegin::class,
        self::OBJECT_END => CompoundEnd::class,
        self::ARRAY_END => CompoundEnd::class,
        self::COLON => Colon::class,
        self::SCALAR_CONST => Constant::class,
        self::SCALAR_STRING => ScalarString::class,
    ];
}
