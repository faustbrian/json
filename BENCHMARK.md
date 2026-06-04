# Benchmarking

JSON benchmarks run through `cline/bench`.

The benchmark suite lives in `benchmark/`.

## Commands

```bash
composer bench
composer bench:memory
composer bench:save
composer bench:compare
```

- `composer bench` measures throughput across eager decode strategies
- `composer bench:memory` measures peak memory for the large fixture
- `composer bench:save` stores the current throughput results as a
  baseline snapshot
- `composer bench:compare` compares the latest throughput run against
  that saved snapshot

## Reading the Results

The package has three distinct performance stories:

### 1. Eager Full Decode

Use this mental model when you need the whole document immediately as a
PHP array or scalar graph.

- `json_decode()` is the baseline eager decoder
- `simdjson_decode()` is often the fastest eager decoder when the
  extension is available
- `JsonParser::parse(...)->toArray()` is usually slower in this mode

If your application only needs eager full decode, native decoders are
normally the right choice.

### 2. Eager Parser Materialization

`JsonParser::parse(...)->toArray()` is still useful when you want the
same parser API over many source types or want decoder/pointer behavior
to stay package-owned, but it is not the main performance story of the
package.

Treat this mode as API symmetry and integration convenience, not as the
fastest full-document decode path.

### 3. Lazy Or Selective Traversal

This is the mode the package is really optimized around.

Use:

- `lazy()`
- `lazyPointer(...)`
- `lazyPointers(...)`
- direct traversal without `toArray()`

These flows avoid full eager materialization and are where the package
can stay much flatter in peak memory than eager decoders.

## Throughput Versus Memory

Throughput benchmarks and memory benchmarks answer different questions.

- `composer bench` answers: how fast is each full parse strategy?
- `composer bench:memory` answers: how much peak memory does each
  strategy consume on the large fixture?

It is normal for eager native decoders to win on throughput while lazy
or selective parser traversal wins on peak memory.

## Docker Workflow

This repository runs its normal package tooling through Docker and the
`just` wrapper. If you want to stay inside the repo-standard workflow,
run:

```bash
just bench
just bench-memory
```

The Docker image includes the `simdjson` extension for benchmark runs,
so throughput comparisons include `simdjson_decode()` automatically
inside that environment.
