<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\Dataset;
use Cline\Json\Decoders\DecodedValue;
use Cline\Json\Decoders\JsonDecoder;

it('decodes values when a JSON is valid', function (bool $decodesToArray, string $json, mixed $value): void {
    expect($decoded = new JsonDecoder($decodesToArray)->decode($json))
        ->toBeInstanceOf(DecodedValue::class)
        ->succeeded->toBeTrue()
        ->value->toEqual($value)
        ->error->toBeNull()
        ->code->toBeNull()
        ->exception->toBeNull();

    expect($decoded->json)->toBeNull();
})->with(Dataset::forDecoders());

it('reports issues when a JSON is not valid', function (): void {
    $json = '[1a]';
    $e = new JsonException('Syntax error', 4);

    expect($decoded = new JsonDecoder()->decode($json))
        ->toBeInstanceOf(DecodedValue::class)
        ->succeeded->toBeFalse()
        ->value->toBeNull()
        ->error->toBe($e->getMessage())
        ->code->toBe($e->getCode())
        ->exception->toEqual($e);

    expect($decoded->json)->toBe($json);
});
