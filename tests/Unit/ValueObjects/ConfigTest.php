<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\Decoders\JsonDecoder;
use Cline\Json\Pointers\Pointer;
use Cline\Json\Tokens\Parser;
use Cline\Json\ValueObjects\Config;

it('resets pointers to a root lazy pointer when cloned', function (): void {
    $config = new Config();
    $config->pointers->add(
        new Pointer('/data'),
    );

    $cloned = clone $config;

    expect((string) $config->pointers->matching())->toBe('/data')
        ->and($config->pointers->matching()->isLazy)->toBeFalse()
        ->and((string) $cloned->pointers->matching())->toBe('')
        ->and($cloned->pointers->matching()->isLazy)->toBeTrue();
});

it('preserves parser policy when cloned', function (): void {
    $config = new Config();
    $decoder = new JsonDecoder(false, 42);
    $syntaxCallback = fn (): string => 'syntax';
    $decodingCallback = fn (): string => 'decoding';
    $wrapper = fn (Parser $parser): Parser => $parser;

    $config->decoder = $decoder;
    $config->bytes = 4_096;
    $config->onSyntaxError = $syntaxCallback;
    $config->onDecodingError = $decodingCallback;
    $config->wrapper = $wrapper;

    $cloned = clone $config;

    expect($cloned->decoder)->toBe($decoder)
        ->and($cloned->bytes)->toBe(4_096)
        ->and($cloned->onSyntaxError)->toBe($syntaxCallback)
        ->and($cloned->onDecodingError)->toBe($decodingCallback)
        ->and($cloned->wrapper)->toBe($wrapper);
});
