<?php declare(strict_types=1);

namespace Benchmark;

if (function_exists('simdjson_decode')) {
    #[\Cline\Bench\Attributes\Scenario('decode')]
    #[\Cline\Bench\Attributes\Competitor('simdjson')]
    #[\Cline\Bench\Attributes\Group(['json', 'decode', 'comparison'])]
    #[\Cline\Bench\Attributes\Iterations(5)]
    #[\Cline\Bench\Attributes\Warmup(1)]
    final class SimdjsonDecodeBench extends \Benchmark\Support\AbstractJsonBench
    {
        #[\Cline\Bench\Attributes\Bench('from-string')]
        #[\Cline\Bench\Attributes\Revolutions(50)]
        #[\Cline\Bench\Attributes\Params([
            ['fixture' => 'simple-array'],
            ['fixture' => 'complex-object'],
            ['fixture' => 'complex-array'],
        ])]
        public function benchFromString(string $fixture): void
        {
            simdjson_decode($this->payload($fixture), true, 512);
        }

        #[\Cline\Bench\Attributes\Bench('from-string-large')]
        #[\Cline\Bench\Attributes\Revolutions(3)]
        #[\Cline\Bench\Attributes\Params([
            ['fixture' => 'large-data'],
        ])]
        public function benchFromStringLarge(string $fixture): void
        {
            simdjson_decode($this->payload($fixture), true, 512);
        }

        #[\Cline\Bench\Attributes\Bench('from-file')]
        #[\Cline\Bench\Attributes\Revolutions(20)]
        #[\Cline\Bench\Attributes\Params([
            ['fixture' => 'complex-object'],
            ['fixture' => 'complex-array'],
        ])]
        public function benchFromFile(string $fixture): void
        {
            simdjson_decode(file_get_contents($this->path($fixture)), true, 512);
        }

        #[\Cline\Bench\Attributes\Bench('from-file-large')]
        #[\Cline\Bench\Attributes\Revolutions(2)]
        #[\Cline\Bench\Attributes\Params([
            ['fixture' => 'large-data'],
        ])]
        public function benchFromFileLarge(string $fixture): void
        {
            simdjson_decode(file_get_contents($this->path($fixture)), true, 512);
        }
    }
}
