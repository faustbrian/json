<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\Dataset;
use Cline\Json\Decoders\DecodedValue;
use Cline\Json\Exceptions\DecodingException;
use Cline\Json\Exceptions\SyntaxException;
use Cline\Json\JsonParser;

it('throws a syntax exception on unexpected tokens', function (string $json, string $unexpected, int $position): void {
    expect(fn () => JsonParser::parse($json)->traverse())
        ->toThrow(SyntaxException::class, sprintf("Syntax error: unexpected '%s' at position %d", $unexpected, $position));
})->with(Dataset::forSyntaxErrors());

it('lets the user handle syntax errors', function (): void {
    JsonParser::parse('{a}')
        ->onSyntaxError(function (SyntaxException $e): void {
            expect($e)
                ->getMessage()->toBe("Syntax error: unexpected 'a' at position 1")
                ->value->toBe('a')
                ->position->toBe(1);
        })
        ->traverse();
});

it('throws a decoding exception if unable to decode a JSON fragment', function (): void {
    JsonParser::parse(jsonFixture('errors/decoding.json'))->traverse();
})->throws(
    DecodingException::class,
    extension_loaded('simdjson')
        ? 'Decoding error: Problem while parsing a number'
        : 'Decoding error: Syntax error',
);

it('lets the user handle decoding errors', function (): void {
    $decodingErrors = [];

    JsonParser::parse(jsonFixture('errors/decoding.json'))
        ->onDecodingError(function (DecodedValue $decoded) use (&$decodingErrors): void {
            $decodingErrors[] = $decoded->json;
        })
        ->traverse();

    expect($decodingErrors)->toBe(['1a', '""b', '3.c14', '[f]']);
});

it('lets the user patch decoding errors', function (string $json, mixed $patch, array $patched): void {
    expect(JsonParser::parse($json)->patchDecodingError($patch))->toParseTo($patched);
})->with(Dataset::forDecodingErrorsPatching());
