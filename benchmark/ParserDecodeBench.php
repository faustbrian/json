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
use Cline\Json\JsonParser;

#[Scenario('decode')]
#[Competitor('parser')]
#[Group(['json', 'decode', 'comparison'])]
#[Iterations(5)]
#[Warmup(1)]
final class ParserDecodeBench extends AbstractJsonBench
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
        JsonParser::parse($this->payload($fixture))->toArray();
    }

    #[Bench('from-string-large')]
    #[Revolutions(3)]
    #[Params([
        ['fixture' => 'large-data'],
    ])]
    public function benchFromStringLarge(string $fixture): void
    {
        JsonParser::parse($this->payload($fixture))->toArray();
    }

    #[Bench('from-file')]
    #[Revolutions(20)]
    #[Params([
        ['fixture' => 'complex-object'],
        ['fixture' => 'complex-array'],
    ])]
    public function benchFromFile(string $fixture): void
    {
        JsonParser::parse($this->path($fixture))->toArray();
    }

    #[Bench('from-file-large')]
    #[Revolutions(2)]
    #[Params([
        ['fixture' => 'large-data'],
    ])]
    public function benchFromFileLarge(string $fixture): void
    {
        JsonParser::parse($this->path($fixture))->toArray();
    }
}
