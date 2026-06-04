[![GitHub Workflow Status][ico-tests]][link-tests]
[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]](LICENSE.md)
[![Total Downloads][ico-downloads]][link-downloads]

------

# json

Memory-efficient pull parser for large JSON sources in Laravel and PHP
applications.

## Requirements

- PHP 8.5+

## Installation

```bash
composer require cline/json
```

## Quick Example

```php
use Cline\Json\JsonParser;

$records = JsonParser::parse(storage_path('app/records.json'))
    ->pointer('/data')
    ->toArray();
```

## Documentation

- Consumer guide: [USAGE.md](USAGE.md)
- Benchmarking guide: [BENCHMARK.md](BENCHMARK.md)

## Supported API Surface

The stable, consumer-facing API is centered on:

- `Cline\Json\JsonParser`
- the `parseJson()` helper
- string-based pointer selection through `pointer()`, `pointers()`,
  `lazyPointer()`, and `lazyPointers()`
- decoder customization through `Cline\Json\Decoders\Decoder`,
  `JsonDecoder`, and `SimdjsonDecoder`
- package exceptions that implement
  `Cline\Json\Exceptions\JsonParserException`

Lazy traversal may yield nested `Cline\Json\Tokens\Parser` instances.
That nested parser type is part of the lazy traversal contract.

Lower-level namespaces such as `Concerns\*`, `ValueObjects\*`,
`Sources\StreamWrapper`, `Sources\JsonResource`, and most token support
classes exist for implementation and integration purposes. They are
autoloaded, but they are not the primary consumer API this package
optimizes around.

## Benchmarks

The package ships with throughput and memory benchmarks. See
[BENCHMARK.md](BENCHMARK.md) for when to use eager decode,
eager parser materialization, and lazy/selective traversal.

## Change log

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) and [CODE_OF_CONDUCT](CODE_OF_CONDUCT.md) for details.

## Security

If you discover any security related issues, please use the [GitHub security reporting form][link-security] rather than the issue queue.

## Credits

- [Brian Faust][link-maintainer]
- [All Contributors][link-contributors]

## License

The MIT License. Please see [License File](LICENSE.md) for more information.

[ico-tests]: https://github.com/faustbrian/json/actions/workflows/quality-assurance.yaml/badge.svg
[ico-version]: https://img.shields.io/packagist/v/cline/json.svg
[ico-license]: https://img.shields.io/badge/License-MIT-green.svg
[ico-downloads]: https://img.shields.io/packagist/dt/cline/json.svg

[link-tests]: https://github.com/faustbrian/json/actions
[link-packagist]: https://packagist.org/packages/cline/json
[link-downloads]: https://packagist.org/packages/cline/json
[link-security]: https://github.com/faustbrian/json/security
[link-maintainer]: https://github.com/faustbrian
[link-contributors]: ../../contributors
