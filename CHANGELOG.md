# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- Registered the recursive wrapping Pest dataset explicitly so CI no
  longer depends on inline scalar dataset interpretation.
- Renamed the test fixture helper to `jsonFixture()` so Pest v4 does not
  shadow it with its own global `fixture()` helper on Linux CI.

### Added
- Imported the initial `Cline\Json\JsonParser` implementation and test
  suite from the reference parser.
- Added a `cline/bench` comparison suite for native `json_decode()` and
  the package parser across representative payload sizes, including a
  large extracted fixture.
- Added repository-level maintainer guidance in `AGENTS.md`.
- Added package-specific source-contract exceptions for direct source
  adapters, replacing generic logic errors with catchable
  `JsonParserException` implementations.
- Added [USAGE.md](USAGE.md) and [BENCHMARK.md](BENCHMARK.md) so the
  root README can stay concise while consumer guidance and benchmark
  interpretation remain package-owned.
- Added structural package tests for strict types, exception coverage,
  generic exception leak prevention, and configuration clone behavior.

### Changed
- Documented the package exception contract in `README.md`, including
  catching `JsonParserException` and the direct-adapter configuration
  failures it now surfaces.
- Clarified the supported API surface in `README.md`, including the
  primary parser entry points, lower-level source adapters, and the
  internal implementation namespaces the package does not optimize as
  its main consumer API.
