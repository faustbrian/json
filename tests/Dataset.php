<?php declare(strict_types=1);

/**
 * Copyright (C) Brian Faust
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cline\Json;

use Cline\Json\Decoders\DecodedValue;
use Cline\Json\Sources;
use Cline\Json\Sources\AnySource;
use Cline\Json\Sources\CustomSource;
use Cline\Json\Sources\Endpoint;
use Cline\Json\Sources\Filename;
use Cline\Json\Sources\IterableSource;
use Cline\Json\Sources\Json;
use Cline\Json\Sources\JsonResource;
use Cline\Json\Sources\LaravelClientRequest;
use Cline\Json\Sources\LaravelClientResponse;
use Cline\Json\Sources\Psr7Message;
use Cline\Json\Sources\Psr7Stream;
use Cline\Json\Tokens\Parser;
use DirectoryIterator;
use Generator;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as Psr7Request;
use GuzzleHttp\Psr7\Response as Psr7Response;
use GuzzleHttp\Psr7\Stream;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\Response;
use Mockery;
use Psr\Http\Message\ResponseInterface;

use function explode;
use function file_get_contents;
use function fopen;
use function jsonFixture;
use function sprintf;
use function str_split;
use function strlen;
use function strrev;
use function vsprintf;

/**
 * The dataset provider.
 */
final class Dataset
{
    /**
     * Retrieve the dataset to test parsing
     */
    public static function forParsing(): Generator
    {
        foreach (self::fixtures() as $fixture) {
            $name = $fixture->getBasename('.json');

            yield [
                file_get_contents($fixture->getRealPath()),
                require jsonFixture(sprintf('parsing/%s.php', $name)),
            ];
        }
    }

    /**
     * Retrieve the dataset to test recursive parser wrapping
     */
    public static function forRecursiveWrapping(): Generator
    {
        $source = jsonFixture('json/complex_array.json');

        yield 'first-run' => [$source];

        yield 'second-run' => [$source];
    }

    /**
     * Retrieve the dataset to test invalid pointers
     */
    public static function forInvalidPointers(): Generator
    {
        yield from ['abc', '/foo~2', '/~', ' '];
    }

    /**
     * Retrieve the dataset to test single pointers
     */
    public static function forSinglePointers(): Generator
    {
        yield from self::forSinglePointersWithFixture('pointers/single_pointer.php');
    }

    /**
     * Retrieve the dataset to test single pointers eager loading
     */
    public static function forSinglePointersToArray(): Generator
    {
        yield from self::forSinglePointersWithFixture('pointers/single_pointer_to_array.php');
    }

    /**
     * Retrieve the dataset to test the key update
     */
    public static function forKeyUpdate(): Generator
    {
        $json = jsonFixture('json/complex_object.json');
        $pointers = [
            '/type' => function ($value, &$key): void {
                $key = 'foo';
            },
        ];

        yield [$json, $pointers, ['foo' => 'donut']];
    }

    /**
     * Retrieve the dataset to test multiple pointers
     */
    public static function forMultiplePointers(): Generator
    {
        yield from self::forMultiplePointersWithFixture('pointers/multiple_pointers.php');
    }

    /**
     * Retrieve the dataset to test multiple pointers eager loading
     */
    public static function forMultiplePointersToArray(): Generator
    {
        yield from self::forMultiplePointersWithFixture('pointers/multiple_pointers_to_array.php');
    }

    /**
     * Retrieve the dataset to test intersecting pointers with wildcards
     */
    public static function forIntersectingPointersWithWildcards(): Generator
    {
        $json = jsonFixture('json/complex_object.json');

        $pointers = [
            '/topping/6/type' => fn (string $value): string => $value.' @ /topping/6/type',
            '/topping/-/type' => fn (string $value): string => $value.' @ /topping/-/type',
            '/topping/0/type' => fn (string $value): string => $value.' @ /topping/0/type',
            '/topping/2/type' => fn (string $value): string => $value.' @ /topping/2/type',
        ];

        $parsed = [
            'type' => [
                'None @ /topping/0/type',
                'Glazed @ /topping/-/type',
                'Sugar @ /topping/2/type',
                'Powdered Sugar @ /topping/-/type',
                'Chocolate with Sprinkles @ /topping/-/type',
                'Chocolate @ /topping/-/type',
                'Maple @ /topping/6/type',
            ],
        ];

        yield [$json, $pointers, $parsed];
    }

    /**
     * Retrieve the dataset to test intersecting pointers
     */
    public static function forIntersectingPointers(): Generator
    {
        $json = jsonFixture('json/complex_object.json');
        $message = 'The pointers [%s] and [%s] are intersecting';
        $pointersByIntersection = [
            '/topping,/topping/0' => [
                '/topping',
                '/topping/0',
            ],
            '/topping/0,/topping' => [
                '/topping/0',
                '/topping',
            ],
            '/topping,/topping/-' => [
                '/topping',
                '/topping/-',
            ],
            '/topping/-,/topping' => [
                '/topping/-',
                '/topping',
            ],
            '/topping/0/type,/topping' => [
                '/topping/0/type',
                '/topping/-/type',
                '/topping',
            ],
            '/topping,/topping/-/type' => [
                '/topping',
                '/topping/-/type',
                '/topping/0/type',
            ],
            '/topping/-/type,/topping/-/type/baz' => [
                '/topping/-/type',
                '/topping/-/types',
                '/topping/-/type/baz',
            ],
            '/topping/-/type/baz,/topping/-/type' => [
                '/topping/-/type/baz',
                '/topping/-/type',
                '/topping/-/types',
            ],
        ];

        foreach ($pointersByIntersection as $intersection => $pointers) {
            yield [$json, $pointers, vsprintf($message, explode(',', $intersection))];
        }
    }

    /**
     * Retrieve the dataset to test single lazy pointers
     */
    public static function forSingleLazyPointers(): Generator
    {
        $json = jsonFixture('json/complex_object.json');
        $sequenceByPointer = [
            '' => [
                fn ($value, $key) => $key->toBe('id')->and($value)->toBe('0001'),
                fn ($value, $key) => $key->toBe('type')->and($value)->toBe('donut'),
                fn ($value, $key) => $key->toBe('name')->and($value)->toBe('Cake'),
                fn ($value, $key) => $key->toBe('ppu')->and($value)->toBe(0.55),
                fn ($value, $key) => $key->toBe('batters')->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe('topping')->and($value)->toBeInstanceOf(Parser::class),
            ],
            '/batters/batter/-' => [
                fn ($value, $key) => $key->toBe(0)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(1)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(2)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(3)->and($value)->toBeInstanceOf(Parser::class),
            ],
            '/topping/-' => [
                fn ($value, $key) => $key->toBe(0)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(1)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(2)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(3)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(4)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(5)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(6)->and($value)->toBeInstanceOf(Parser::class),
            ],
        ];

        foreach ($sequenceByPointer as $pointer => $sequence) {
            yield [$json, $pointer, $sequence];
        }
    }

    /**
     * Retrieve the dataset to test multiple lazy pointers
     */
    public static function forMultipleLazyPointers(): Generator
    {
        $json = jsonFixture('json/complex_object.json');
        $sequenceByPointer = [
            '/topping,/batters' => [
                fn ($value, $key) => $key->toBe('batters')->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe('topping')->and($value)->toBeInstanceOf(Parser::class),
            ],
            '/topping/-,/batters/batter' => [
                fn ($value, $key) => $key->toBe('batter')->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(0)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(1)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(2)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(3)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(4)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(5)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(6)->and($value)->toBeInstanceOf(Parser::class),
            ],
        ];

        foreach ($sequenceByPointer as $pointers => $sequence) {
            yield [$json, explode(',', $pointers), $sequence];
        }
    }

    /**
     * Retrieve the dataset to test recursive lazy loading
     */
    public static function forRecursiveLazyLoading(): Generator
    {
        $json = jsonFixture('json/complex_object.json');
        $expectedByKeys = [
            'batters,batter' => [
                ['id' => '1001', 'type' => 'Regular'],
                ['id' => '1002', 'type' => 'Chocolate'],
                ['id' => '1003', 'type' => 'Blueberry'],
                ['id' => '1004', 'type' => "Devil's Food"],
            ],
            'topping' => [
                ['id' => '5001', 'type' => 'None'],
                ['id' => '5002', 'type' => 'Glazed'],
                ['id' => '5005', 'type' => 'Sugar'],
                ['id' => '5007', 'type' => 'Powdered Sugar'],
                ['id' => '5006', 'type' => 'Chocolate with Sprinkles'],
                ['id' => '5003', 'type' => 'Chocolate'],
                ['id' => '5004', 'type' => 'Maple'],
            ],
        ];

        foreach ($expectedByKeys as $keys => $expected) {
            $keys = explode(',', $keys);

            yield [$json, '/'.$keys[0], $keys, $expected];
        }
    }

    /**
     * Retrieve the dataset to test mixed pointers
     */
    public static function forMixedPointers(): Generator
    {
        $json = jsonFixture('json/complex_object.json');
        $pointersList = [
            [
                '/name' => fn (string $name): string => 'name_'.$name,
            ],
            [
                '/id' => fn (string $id): string => 'id_'.$id,
                '/type' => fn (string $type): string => 'type_'.$type,
            ],
        ];
        $lazyPointers = [
            [
                '/batters/batter' => fn (Parser $batter): string => $batter::class,
            ],
            [
                '/batters' => fn (Parser $batters): string => $batters::class,
                '/topping' => fn (Parser $topping): string => $topping::class,
            ],
        ];
        $expected = [
            [
                'name' => 'name_Cake',
                'batter' => Parser::class,
            ],
            [
                'id' => 'id_0001',
                'type' => 'type_donut',
                'batters' => Parser::class,
                'topping' => Parser::class,
            ],
        ];

        foreach ($pointersList as $index => $pointers) {
            yield [$json, $pointers, $lazyPointers[$index], $expected[$index]];
        }
    }

    /**
     * Retrieve the dataset to test a global lazy pointer
     */
    public static function forGlobalLazyPointer(): Generator
    {
        $sequenceByFixture = [
            'complex_object' => [
                fn ($value, $key) => $key->toBe('id')->and($value)->toBe('0001'),
                fn ($value, $key) => $key->toBe('type')->and($value)->toBe('donut'),
                fn ($value, $key) => $key->toBe('name')->and($value)->toBe('Cake'),
                fn ($value, $key) => $key->toBe('ppu')->and($value)->toBe(0.55),
                fn ($value, $key) => $key->toBe('batters')->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe('topping')->and($value)->toBeInstanceOf(Parser::class),
            ],
            'complex_array' => [
                fn ($value, $key) => $key->toBe(0)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(1)->and($value)->toBeInstanceOf(Parser::class),
                fn ($value, $key) => $key->toBe(2)->and($value)->toBeInstanceOf(Parser::class),
            ],
        ];

        foreach ($sequenceByFixture as $fixture => $sequence) {
            yield [jsonFixture(sprintf('json/%s.json', $fixture)), $sequence];
        }
    }

    /**
     * Retrieve the dataset to test syntax errors
     */
    public static function forSyntaxErrors(): Generator
    {
        yield from require jsonFixture('errors/syntax.php');
    }

    /**
     * Retrieve the dataset to test decoding errors patching
     */
    public static function forDecodingErrorsPatching(): Generator
    {
        $patches = [null, 'baz', 123];
        $json = '[1a, ""b, "foo", 3.1c4, falsed, null, [1, 2e], {"bar": 1, "baz"f: 2}]';
        $patchJson = fn (mixed $patch): array => [$patch, $patch, 'foo', $patch, $patch, null, $patch, $patch];

        foreach ($patches as $patch) {
            yield [$json, $patch, $patchJson($patch)];
        }

        $patch = fn (DecodedValue $decoded): string => strrev((string) $decoded->json);
        $patched = ['a1', 'b""', 'foo', '4c1.3', 'deslaf', null, ']e2,1[', '}2:f"zab",1:"rab"{'];

        yield [$json, $patch, $patched];
    }

    /**
     * Retrieve the dataset to test sources requiring Guzzle
     */
    public static function forSourcesRequiringGuzzle(): Generator
    {
        $sources = [Endpoint::class, Sources\Psr7Request::class];

        foreach ($sources as $source) {
            yield Mockery::mock($source)
                ->makePartial()
                ->shouldAllowMockingProtectedMethods()
                ->shouldReceive('guzzleIsInstalled')
                ->andReturn(false)
                ->getMock();
        }
    }

    /**
     * Retrieve the dataset to test decoders
     */
    public static function forDecoders(): Generator
    {
        $json = '{"foo":"bar"}';
        $values = [
            true => ['foo' => 'bar'],
            false => (object) ['foo' => 'bar'],
        ];

        foreach ([true, false] as $decodesToArray) {
            yield [$decodesToArray, $json, $values[$decodesToArray]];
        }
    }

    /**
     * Retrieve the dataset to test sources
     */
    public static function forSources(): Generator
    {
        $parsed = require jsonFixture('parsing/simple_array.php');
        $path = jsonFixture('json/simple_array.json');
        $json = file_get_contents($path);
        $size = strlen($json);
        $request = new Psr7Request('GET', 'foo');

        $response = Mockery::mock(ResponseInterface::class)
            ->shouldReceive('getBody')
            ->andReturnUsing(fn (): Stream => new Stream(fopen($path, 'rb')))
            ->getMock();

        $client = Mockery::mock(Client::class)
            ->shouldReceive('get', 'sendRequest')
            ->andReturn($response)
            ->getMock();

        $endpoint = Mockery::mock(Endpoint::class, ['https://example.com'])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods()
            ->shouldReceive('guzzle')
            ->andReturn($client)
            ->getMock();

        $laravelClientRequest = Mockery::mock(LaravelClientRequest::class, [new Request($request)])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods()
            ->shouldReceive('guzzle')
            ->andReturn($client)
            ->getMock();

        $psr7Response = Mockery::mock(Psr7Response::class)
            ->shouldReceive('getBody')
            ->andReturn(
                new Stream(fopen($path, 'rb')),
            )
            ->getMock();

        $psr7Request = Mockery::mock(Sources\Psr7Request::class, [$request])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods()
            ->shouldReceive('guzzle')
            ->andReturn($client)
            ->getMock();

        $sources = [
            new AnySource(
                new Json($json),
            ),
            new CustomSource(
                new Json($json),
            ),
            $endpoint,
            new Filename($path),
            new IterableSource(str_split($json)),
            new Json($json),
            new JsonResource(fopen($path, 'rb')),
            $laravelClientRequest,
            new LaravelClientResponse(
                new Response($psr7Response),
            ),
            new Psr7Message($response),
            $psr7Request,
            new Psr7Stream(
                new Stream(fopen($path, 'rb')),
            ),
        ];

        foreach ($sources as $source) {
            yield [$source, $size, $parsed];
        }
    }

    /**
     * Retrieve the fixtures
     *
     * @return Generator<int, DirectoryIterator>
     */
    private static function fixtures(): Generator
    {
        foreach (new DirectoryIterator(jsonFixture('json')) as $file) {
            if ($file->isDot()) {
                continue;
            }

            yield $file;
        }
    }

    /**
     * Retrieve the dataset to test single pointers with the given fixture
     */
    private static function forSinglePointersWithFixture(string $path): Generator
    {
        $singlePointers = require jsonFixture($path);

        foreach ($singlePointers as $fixture => $pointers) {
            $json = file_get_contents(jsonFixture(sprintf('json/%s.json', $fixture)));

            foreach ($pointers as $pointer => $value) {
                yield [$json, $pointer, $value];
            }
        }
    }

    /**
     * Retrieve the dataset to test multiple pointers with the given fixture
     */
    private static function forMultiplePointersWithFixture(string $path): Generator
    {
        $multiplePointers = require jsonFixture($path);

        foreach ($multiplePointers as $fixture => $valueByPointers) {
            $json = file_get_contents(jsonFixture(sprintf('json/%s.json', $fixture)));

            foreach ($valueByPointers as $pointers => $value) {
                yield [$json, explode(',', $pointers), $value];
            }
        }
    }
}
