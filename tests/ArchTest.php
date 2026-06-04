<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\Exceptions\JsonParserException;
use Cline\Json\JsonParser;

arch('source files use strict types')
    ->expect('Cline\\Json')
    ->toUseStrictTypes();

arch('the parser entry point stays final and readonly')
    ->expect(JsonParser::class)
    ->toBeFinal()
    ->toBeReadonly();

arch('package exceptions implement the package marker interface')
    ->expect('Cline\\Json\\Exceptions')
    ->classes()
    ->toImplement(JsonParserException::class);

it('keeps raw generic exception throws and throw helpers out of src', function (): void {
    $violations = [];
    $patterns = [
        'throw new LogicException',
        'throw new RuntimeException',
        'throw new InvalidArgumentException',
        'throw_if(',
        'throw_unless(',
        'LogicException::class',
        'RuntimeException::class',
        'InvalidArgumentException::class',
    ];

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(__DIR__.'/../src'),
    );

    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }

        if ($file->getExtension() !== 'php') {
            continue;
        }

        $contents = file_get_contents($file->getPathname());

        foreach ($patterns as $pattern) {
            if (!str_contains($contents, $pattern)) {
                continue;
            }

            $violations[] = sprintf('%s contains `%s`', $file->getFilename(), $pattern);
        }
    }

    expect($violations)->toBe([]);
});
