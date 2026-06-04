# Usage

This is the consumer guide for JSON. It documents the public package
surface for parsing whole payloads, traversing lazily, extracting by
pointer, customizing decoders, and handling parser failures.

## Installation

```bash
composer require cline/json
```

## What JSON Is

JSON is a pull parser for applications that need one of two things:

- a fluent parser API around many JSON source types
- lazy or selective traversal that avoids eager full-document
  materialization

If you only need the whole document as a PHP array as fast as possible,
native `json_decode()` or `simdjson_decode()` is usually the better
tool. This package becomes more compelling when you want lazy traversal,
pointer-based extraction, or a single parser API over files, streams,
requests, and chunk iterables.

## Supported API Surface

The primary public API is:

- `Cline\Json\JsonParser`
- `Cline\Json\parseJson()`
- string-based pointer selection methods on `JsonParser`
- `Cline\Json\Decoders\Decoder`
- `Cline\Json\Decoders\JsonDecoder`
- `Cline\Json\Decoders\SimdjsonDecoder`
- exceptions that implement
  `Cline\Json\Exceptions\JsonParserException`

Lazy traversal may yield nested `Cline\Json\Tokens\Parser` instances.
Treat that parser type as part of the lazy traversal contract.

The package also ships direct source adapters under `Cline\Json\Sources`.
Those adapters are supported when you intentionally instantiate them,
but they are lower-level entry points than `JsonParser::parse()`.

Implementation-detail namespaces such as `Concerns\*`,
`ValueObjects\*`, `Sources\StreamWrapper`, `Sources\JsonResource`, and
the token support classes behind lazy traversal are not the primary API
surface this package is designed around.

## Quick Example

```php
use Cline\Json\JsonParser;

$records = JsonParser::parse(storage_path('app/records.json'))
    ->pointer('/data')
    ->toArray();
```

## Parsing Whole Documents

Use `toArray()` when you want the whole parsed result materialized as a
normal PHP array.

```php
use Cline\Json\JsonParser;

$parsed = JsonParser::parse('{"name":"Brian","active":true}')
    ->toArray();
```

This is the most convenient parser mode, but it also gives up most of
the package's memory advantage because the full document is still being
materialized.

## Lazy Traversal

Use `traverse()` or iterate the parser directly when you want to consume
keys and values incrementally.

```php
use function Cline\Json\parseJson;

$parser = parseJson(storage_path('app/records.json'));

foreach ($parser as $key => $value) {
    // Consume eagerly decoded scalar values one item at a time.
}
```

If you want the entire JSON tree to stay lazy, use `lazy()`.

```php
use Cline\Json\Tokens\Parser;
use function Cline\Json\parseJson;

$stream = parseJson($json)->lazy();

foreach ($stream as $key => $value) {
    if ($value instanceof Parser) {
        foreach ($value as $nestedKey => $nestedValue) {
            // Consume nested structures lazily.
        }
    }
}
```

## Selective Pointer Extraction

Use `pointer()` and `pointers()` for eager extraction of selected paths.

```php
use Cline\Json\JsonParser;

$selected = JsonParser::parse($json)
    ->pointers([
        '/data',
        '/meta',
    ])
    ->toArray();
```

Use `lazyPointer()` and `lazyPointers()` when the selected paths should
remain lazy.

```php
use Cline\Json\Tokens\Parser;
use function Cline\Json\parseJson;

$selected = parseJson($json)->lazyPointer('/data/-');

foreach ($selected as $record) {
    if ($record instanceof Parser) {
        // Each matching record stays lazy.
    }
}
```

Pointer callbacks can transform values or rename keys at extraction
time.

```php
use Cline\Json\JsonParser;

$parsed = JsonParser::parse($json)
    ->pointer('/data', function (mixed $value, mixed &$key): mixed {
        $key = 'records';

        return $value;
    })
    ->toArray();
```

## Supported Source Types

`JsonParser::parse()` resolves the first matching source adapter for the
given payload. Supported entrypoints include:

- raw JSON strings
- local filenames
- iterable chunk sources
- endpoints and URIs
- PSR-7 messages, requests, and streams
- Laravel HTTP client requests and responses
- prebuilt `Cline\Json\Sources\Source` instances

If you instantiate direct source adapters yourself, invalid source
contracts raise package-specific direct adapter contract failures such as
`FilenameExpectedException`, `JsonSourceExpectedException`, or
`Psr7RequestExpectedException`.

## Decoder Customization

The parser uses the built-in `JsonDecoder` by default, or
`SimdjsonDecoder` when the `simdjson` extension is available.

You can override the decoder explicitly:

```php
use Cline\Json\Decoders\JsonDecoder;
use Cline\Json\JsonParser;

$parsed = JsonParser::parse($json)
    ->decoder(new JsonDecoder())
    ->toArray();
```

## Error Handling

All package-level failures implement
`Cline\Json\Exceptions\JsonParserException`.

```php
use Cline\Json\Exceptions\JsonParserException;
use Cline\Json\Exceptions\SyntaxException;
use Cline\Json\JsonParser;

try {
    JsonParser::parse($json)->traverse();
} catch (SyntaxException $exception) {
    report($exception->getMessage());
} catch (JsonParserException $exception) {
    report($exception->getMessage());
}
```

Use `onSyntaxError()` when syntax problems should be observed or
transformed during traversal.

```php
use Cline\Json\Exceptions\SyntaxException;
use function Cline\Json\parseJson;

parseJson('{oops}')
    ->onSyntaxError(function (SyntaxException $exception): void {
        report($exception->getMessage());
    })
    ->traverse();
```

Use `onDecodingError()` or `patchDecodingError()` when malformed scalar
fragments should be intercepted.

```php
use Cline\Json\Decoders\DecodedValue;
use function Cline\Json\parseJson;

$parsed = parseJson('[1a, 2, 3]')
    ->patchDecodingError(function (DecodedValue $decoded): mixed {
        return $decoded->json;
    })
    ->toArray();
```

## Parser Tuning

Use `bytes()` to change how many bytes are read per chunk.

```php
use function Cline\Json\parseJson;

$parser = parseJson($json)->bytes(4_096);
```

Use `wrap()` when lazy nested parsers should be transformed into another
iterable representation.

```php
use Cline\Json\Tokens\Parser;
use Generator;
use function Cline\Json\parseJson;

$wrapped = parseJson($json)
    ->wrap(fn (Parser $parser): Generator => yield from $parser)
    ->lazy();
```
