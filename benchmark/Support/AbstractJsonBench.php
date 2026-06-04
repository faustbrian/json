<?php declare(strict_types=1);

namespace Benchmark\Support;

use RuntimeException;

use function file_get_contents;
use function sprintf;

abstract class AbstractJsonBench
{
    /**
     * @var array<string, string>
     */
    private array $fixturePaths;

    /**
     * @var array<string, string>
     */
    private array $payloads = [];

    public function __construct()
    {
        $this->fixturePaths = [
            'simple-array' => __DIR__.'/../Fixtures/simple_array.json',
            'complex-object' => __DIR__.'/../Fixtures/complex_object.json',
            'complex-array' => __DIR__.'/../Fixtures/complex_array.json',
            'large-data' => __DIR__.'/../Fixtures/large_data.json',
        ];
    }

    protected function payload(string $fixture): string
    {
        if (isset($this->payloads[$fixture])) {
            return $this->payloads[$fixture];
        }

        $path = $this->path($fixture);
        $payload = file_get_contents($path);

        if ($payload === false) {
            throw new RuntimeException(sprintf('Unable to read fixture [%s].', $path));
        }

        return $this->payloads[$fixture] = $payload;
    }

    protected function path(string $fixture): string
    {
        return $this->fixturePaths[$fixture]
            ?? throw new RuntimeException(sprintf('Unknown fixture [%s].', $fixture));
    }
}
