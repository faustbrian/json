<?php declare(strict_types=1);

namespace Benchmark;

use Benchmark\Support\AbstractJsonBench;
use Cline\Bench\Attributes\Bench;
use Cline\Bench\Attributes\Competitor;
use Cline\Bench\Attributes\Group;
use Cline\Bench\Attributes\Iterations;
use Cline\Bench\Attributes\Params;
use Cline\Bench\Attributes\Revolutions;
use Cline\Bench\Attributes\Scenario;
use Cline\Bench\Attributes\Warmup;

use function file_get_contents;
use function json_decode;

#[Scenario('decode')]
#[Competitor('native')]
#[Group(['json', 'decode', 'comparison'])]
#[Iterations(5)]
#[Warmup(1)]
final class NativeDecodeBench extends AbstractJsonBench
{
    #[Bench('from-string')]
    #[Revolutions(50)]
    #[Params([
        ['fixture' => 'simple-array'],
        ['fixture' => 'complex-object'],
        ['fixture' => 'complex-array'],
    ])]
    public function benchFromString(string $fixture): void
    {
        json_decode($this->payload($fixture), true, 512, JSON_THROW_ON_ERROR);
    }

    #[Bench('from-string-large')]
    #[Revolutions(3)]
    #[Params([
        ['fixture' => 'large-data'],
    ])]
    public function benchFromStringLarge(string $fixture): void
    {
        json_decode($this->payload($fixture), true, 512, JSON_THROW_ON_ERROR);
    }

    #[Bench('from-file')]
    #[Revolutions(20)]
    #[Params([
        ['fixture' => 'complex-object'],
        ['fixture' => 'complex-array'],
    ])]
    public function benchFromFile(string $fixture): void
    {
        json_decode(file_get_contents($this->path($fixture)), true, 512, JSON_THROW_ON_ERROR);
    }

    #[Bench('from-file-large')]
    #[Revolutions(2)]
    #[Params([
        ['fixture' => 'large-data'],
    ])]
    public function benchFromFileLarge(string $fixture): void
    {
        json_decode(file_get_contents($this->path($fixture)), true, 512, JSON_THROW_ON_ERROR);
    }
}
