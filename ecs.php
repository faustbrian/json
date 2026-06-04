<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\CodingStandard\EasyCodingStandard\Factory;
use PhpCsFixer\Fixer\Alias\MbStrFunctionsFixer;
use PhpCsFixer\Fixer\ClassNotation\FinalClassFixer;
use PhpCsFixer\Fixer\Strict\StrictComparisonFixer;
use PhpCsFixerCustomFixers\Fixer\NoReferenceInFunctionDefinitionFixer;
use PhpCsFixerCustomFixers\Fixer\ReadonlyPromotedPropertiesFixer;

return Factory::create(
    paths: [__DIR__.'/src', __DIR__.'/tests'],
    skip: [
        MbStrFunctionsFixer::class => [
            __DIR__.'/src/Sources/Json.php',
            __DIR__.'/src/Tokens/Lexer.php',
            __DIR__.'/tests/Dataset.php',
        ],
        FinalClassFixer::class => [
            __DIR__.'/src/Sources/Endpoint.php',
            __DIR__.'/src/Sources/Psr7Request.php',
            __DIR__.'/src/Sources/LaravelClientRequest.php',
        ],
        NoReferenceInFunctionDefinitionFixer::class => [
            __DIR__.'/tests/Dataset.php',
        ],
        ReadonlyPromotedPropertiesFixer::class => [
            __DIR__.'/src/Decoders/DecodedValue.php',
        ],
        StrictComparisonFixer::class => [
            __DIR__.'/src/Pointers/Pointer.php',
            __DIR__.'/src/Pointers/Pointers.php',
        ],
    ],
);
