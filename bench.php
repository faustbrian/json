<?php declare(strict_types=1);

use Cline\Bench\Configuration\BenchConfig;

return BenchConfig::default()
    ->withBenchmarkPath('benchmark')
    ->withBootstrapPath('vendor/autoload.php')
    ->withProcessIsolation(true)
    ->withPreferredCompetitors(['native', 'simdjson', 'parser']);
