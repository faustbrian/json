<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Cline\Json\Dataset;
use Cline\Json\Exceptions\CustomSourceExpectedException;
use Cline\Json\Exceptions\FilenameExpectedException;
use Cline\Json\Exceptions\GuzzleRequiredException;
use Cline\Json\Exceptions\InvalidIterableFragmentException;
use Cline\Json\Exceptions\IterableSourceExpectedException;
use Cline\Json\Exceptions\JsonSourceExpectedException;
use Cline\Json\Exceptions\LaravelClientRequestExpectedException;
use Cline\Json\Exceptions\LaravelClientResponseExpectedException;
use Cline\Json\Exceptions\Psr7MessageExpectedException;
use Cline\Json\Exceptions\Psr7RequestExpectedException;
use Cline\Json\Exceptions\Psr7StreamExpectedException;
use Cline\Json\Exceptions\UnsupportedSourceException;
use Cline\Json\JsonParser;
use Cline\Json\Sources\CustomSource;
use Cline\Json\Sources\Filename;
use Cline\Json\Sources\IterableSource;
use Cline\Json\Sources\Json;
use Cline\Json\Sources\LaravelClientRequest;
use Cline\Json\Sources\LaravelClientResponse;
use Cline\Json\Sources\Psr7Message;
use Cline\Json\Sources\Psr7Request;
use Cline\Json\Sources\Psr7Stream;
use Cline\Json\Sources\Source;

it('throws an exception when a JSON source is not supported', function (): void {
    expect(fn () => JsonParser::parse(123)->traverse())
        ->toThrow(UnsupportedSourceException::class, 'Unable to load JSON from the provided source');
});

it('throws an exception when Guzzle is required but not installed', function (Source $source): void {
    expect(fn () => JsonParser::parse($source)->traverse())
        ->toThrow(GuzzleRequiredException::class, 'Guzzle is required to load JSON from endpoints');
})->with(Dataset::forSourcesRequiringGuzzle());

it('supports multiple sources', function (Source $source, int $size, array $parsed): void {
    expect($source)
        ->getIterator()->toBeInstanceOf(Traversable::class)
        ->matches()->toBeTrue()
        ->size()->toBe($size);

    expect(
        new JsonParser($source),
    )->toParseTo($parsed);
})->with(Dataset::forSources());

it('throws package exceptions when direct source adapters receive invalid source contracts', function (Source $source, Closure $operation, string $exception, string $message): void {
    expect(fn () => $operation($source))
        ->toThrow($exception, $message);
})->with([
    'custom source expects a wrapped source instance' => [
        new CustomSource('nope'),
        fn (Source $source): ?int => $source->size(),
        CustomSourceExpectedException::class,
        'CustomSource expects another Source instance.',
    ],
    'filename expects a string path' => [
        new Filename(123),
        fn (Source $source): ?int => $source->size(),
        FilenameExpectedException::class,
        'Filename expects a string source.',
    ],
    'iterable source expects an iterable source' => [
        new IterableSource(123),
        fn (Source $source): ?int => $source->size(),
        IterableSourceExpectedException::class,
        'IterableSource expects an iterable source.',
    ],
    'iterable source expects string fragments' => [
        new IterableSource(['{"ok":', false, '}']),
        fn (Source $source): array => iterator_to_array($source->getIterator()),
        InvalidIterableFragmentException::class,
        'IterableSource expects string fragments.',
    ],
    'json source expects a string payload' => [
        new Json(123),
        fn (Source $source): ?int => $source->size(),
        JsonSourceExpectedException::class,
        'Json expects a string source.',
    ],
    'psr7 message expects a message instance' => [
        new Psr7Message(123),
        fn (Source $source): ?int => $source->size(),
        Psr7MessageExpectedException::class,
        'Psr7Message expects a PSR-7 message.',
    ],
    'psr7 request expects a request instance' => [
        new Psr7Request(123),
        fn (Source $source): ?int => $source->size(),
        Psr7RequestExpectedException::class,
        'Psr7Request expects a PSR-7 request.',
    ],
    'psr7 stream expects a stream instance' => [
        new Psr7Stream(123),
        fn (Source $source): ?int => $source->size(),
        Psr7StreamExpectedException::class,
        'Psr7Stream expects a PSR-7 stream.',
    ],
    'laravel client request expects a laravel request instance' => [
        new LaravelClientRequest(123),
        fn (Source $source): ?int => $source->size(),
        LaravelClientRequestExpectedException::class,
        'LaravelClientRequest expects an Illuminate client request.',
    ],
    'laravel client response expects a laravel response instance' => [
        new LaravelClientResponse(123),
        fn (Source $source): ?int => $source->size(),
        LaravelClientResponseExpectedException::class,
        'LaravelClientResponse expects an Illuminate response.',
    ],
]);
