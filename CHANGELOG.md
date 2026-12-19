# Changelog

All notable changes to `php-tricky-api-sdk` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0] - 2026-12-19

### Added

- `TrickyConnector` reads the dbd.tricky.lol API: `characters()`, `perks()`, `items()` with the killer powers, `addons()`, `offerings()`, `maps()`, `dlcs()` and `shrine()`, each into readonly DTOs that keep the entry as the API sent it in `payload`.
- Enums for the closed sets: `Role`, `Rarity`, `ItemType`, `AddonType`, `Difficulty`, `Gender` and `Height`.
- `TrickyConfig` with the User-Agent, a delay between requests, timeouts and opt-in retries of a `5xx` or no answer at all.
- `TrickyApiException` as the root of every SDK exception, with the status as its code and the answer in `$response`, and `TrickyConnectionException`, `UnexpectedResponseException` and `InvalidConfigException` under it.

[Unreleased]: https://github.com/fkrzski/php-tricky-api-sdk/compare/0.1.0...HEAD
[0.1.0]: https://github.com/fkrzski/php-tricky-api-sdk/releases/tag/0.1.0
