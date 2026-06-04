<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\Decoders\DecodedValue;
use Cline\Json\Exceptions\DecodingException;
use Cline\Json\Exceptions\IntersectingPointersException;
use Cline\Json\Exceptions\InvalidPointerException;
use Cline\Json\Exceptions\UnsupportedSourceException;
use Cline\Json\Pointers\Pointer;

it('preserves decoded value failure metadata in decoding exceptions', function (): void {
    $previous = new RuntimeException('Malformed fragment', 17);
    $decoded = DecodedValue::failed($previous, '1a');
    $exception = DecodingException::fromDecodedValue($decoded);

    expect($exception->decoded)->toBe($decoded)
        ->and($exception->decoded->json)->toBe('1a')
        ->and($exception->decoded->error)->toBe('Malformed fragment')
        ->and($exception->decoded->code)->toBe(17)
        ->and($exception->decoded->exception)->toBe($previous)
        ->and($exception->getMessage())->toBe('Decoding error: Malformed fragment')
        ->and($exception->getCode())->toBe(17);
});

it('preserves the invalid pointer string in invalid pointer exceptions', function (): void {
    $exception = InvalidPointerException::forPointer('/foo~2');

    expect($exception->pointer)->toBe('/foo~2')
        ->and($exception->getMessage())->toBe('The string [/foo~2] is not a valid JSON pointer');
});

it('preserves both pointers in intersecting pointer exceptions', function (): void {
    $existingPointer = new Pointer('/data');
    $newPointer = new Pointer('/data/0');
    $exception = IntersectingPointersException::forPointers($existingPointer, $newPointer);

    expect($exception->pointer1)->toBe($existingPointer)
        ->and($exception->pointer2)->toBe($newPointer)
        ->and($exception->getMessage())->toBe('The pointers [/data] and [/data/0] are intersecting');
});

it('preserves the rejected source in unsupported source exceptions', function (): void {
    $source = fopen('php://temp', 'rb');
    $exception = UnsupportedSourceException::forSource($source);

    expect($exception->source)->toBe($source)
        ->and($exception->getMessage())->toBe('Unable to load JSON from the provided source');
});
