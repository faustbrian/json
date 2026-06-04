<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\Dataset;
use Cline\Json\Decoders\SimdjsonDecoder;
use Cline\Json\JsonParser;
use Cline\Json\Tokens\Parser;
use Pest\Expectation;

use function Cline\Json\parseJson;

it('parses JSON when instantiated', function (string $json, array $parsed): void {
    expect(
        new JsonParser($json),
    )->toParseTo($parsed);
})->with(Dataset::forParsing());

it('parses JSON when instantiated statically', function (string $json, array $parsed): void {
    expect(JsonParser::parse($json))->toParseTo($parsed);
})->with(Dataset::forParsing());

it('parses JSON when calling the helper', function (string $json, array $parsed): void {
    expect(parseJson($json))->toParseTo($parsed);
})->with(Dataset::forParsing());

it('parses with custom decoders', function (string $json, array $parsed): void {
    if (!extension_loaded('simdjson')) {
        $this->markTestSkipped('The simdjson extension is not installed.');
    }

    expect(JsonParser::parse($json)->decoder(
        new SimdjsonDecoder(),
    ))->toParseTo($parsed);
})->with(Dataset::forParsing());

it('parses a custom number of bytes', function (string $json, array $parsed): void {
    expect(JsonParser::parse($json)->bytes(1_024))->toParseTo($parsed);
})->with(Dataset::forParsing());

it('eager loads JSON into an array', function (string $json, array $parsed): void {
    expect(JsonParser::parse($json)->toArray())->toBe($parsed);
})->with(Dataset::forParsing());

it('shows the progress while parsing', function (): void {
    $parser = new JsonParser(jsonFixture('json/simple_array.json'));

    expect($parser->progress()->percentage())->toBe($percentage = 0.0);

    foreach ($parser as $value) {
        expect($percentage)->toBeLessThan($percentage = $parser->progress()->percentage());
    }

    expect($parser->progress()->percentage())->toBe(100.0);
});

it('wraps the parser recursively', function (string $source): void {
    $json = JsonParser::parse($source)->wrap(fn (Parser $parser) => yield from $parser)->lazy();

    expect($json)->traverse(fn (Expectation $value) => $value->toBeWrappedInto(Generator::class));
})->with(Dataset::forRecursiveWrapping());
