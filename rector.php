<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
use Cline\CodingStandard\Rector\Factory;
use Rector\Php82\Rector\Class_\ReadOnlyClassRector;
use Rector\CodingStyle\Rector\ClassLike\NewlineBetweenClassLikeStmtsRector;
use Rector\CodeQuality\Rector\Identical\FlipTypeControlToUseExclusiveTypeRector;
use RectorLaravel\Rector\MethodCall\ContainerBindConcreteWithClosureOnlyRector;
use Rector\DeadCode\Rector\Stmt\RemoveUnreachableStatementRector;
return Factory::create(
    paths: [__DIR__.'/src', __DIR__.'/tests'],
    skip: [
        FlipTypeControlToUseExclusiveTypeRector::class => [
            __DIR__.'/src/Pointers/Pointer.php',
        ],
        RemoveUnreachableStatementRector::class => [__DIR__.'/tests'],
        ReadOnlyClassRector::class => [
            __DIR__.'/src/Decoders/DecodedValue.php',
        ],
        ContainerBindConcreteWithClosureOnlyRector::class,
        NewlineBetweenClassLikeStmtsRector::class,
    ],
);
