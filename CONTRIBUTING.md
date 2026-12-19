# CONTRIBUTING

Contributions are welcome, and are accepted via pull requests.
Please review these guidelines before submitting any pull requests.

This project follows the [Contributor Covenant Code of Conduct](CODE_OF_CONDUCT.md). By participating, you are expected to uphold this code.

## Process

1. Fork the project
2. Create a new branch
3. Code, test, commit and push
4. Open a pull request detailing your changes. Please follow the [template](.github/PULL_REQUEST_TEMPLATE.md).

## Guidelines

* Please ensure the coding style running `composer lint`.
* Send a coherent commit history, making sure each individual commit in your pull request is meaningful.
* You may need to [rebase](https://git-scm.com/book/en/v2/Git-Branching-Rebasing) to avoid merge conflicts.
* Please remember that we follow [SemVer](http://semver.org/).
* Please record any user-facing change under `## [Unreleased]` in `CHANGELOG.md`, following the rules below.

## Backward compatibility

What SemVer covers is listed under [Versioning](https://docs.fkrzski.dev/php-tricky-api-sdk#versioning) in the docs; a change to that surface updates the list too.

* **New classes are `final`.** `TrickyApiException` is the one class meant to be extended.
* **Mark what the SDK builds `@internal`:** a new DTO's constructor and `fromRecord()`, and an exception's named constructors. `InternalApiTest` fails without it.
* **Until 1.0.0, a minor release** (0.1 → 0.2) may break what SemVer covers. Its changelog entry starts with `**BC break.**` and says what callers must update. A patch release never breaks it.
* **A minor release** may also add an endpoint, a DTO property, an enum case, or a `TrickyConfig` argument appended with a default.
* **Tag what a release adds `@since`** with its version, as `@since 0.2.0`: a class, method, property or `TrickyConfig` argument. Anything without the tag dates from 0.1.0.
* **Deprecate before removing** where you can. What a later release removes or renames is marked `@deprecated` first, naming its replacement, and listed under `Deprecated` in the changelog.

## Changelog

`CHANGELOG.md` follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
New entries go under `## [Unreleased]`; keep them uniform:

* **Fixed section order:** Added, Changed, Deprecated, Removed, Fixed, Security. Omit the ones with no entries.
* **Start with the subject, not a verb.** Describe the state after the change — "`Perk` carries the perk's categories", not "Add categories to perks".
* **One sentence for the change, at most one more for the reason or the consequence.** Anything longer belongs in the docs.
* **Name classes exactly as they exist in `src/`,** in backticks — `GetPerksRequest`, not `GetPerks`.
* **Prefix breaking changes with `**BC break.**`** and say what callers must update.
* **Put the issue link last, in parentheses:** `([#20](https://github.com/fkrzski/php-tricky-api-sdk/issues/20))`.
* **No prose paragraph under a version heading** — the sections carry everything.
* **Collapse dependency bumps into a single line** rather than one per package.

## Setup

Clone your fork, then install the dev dependencies:
```bash
composer install
```
## Lint

Lint your code:
```bash
composer lint
```
## Tests

Run all tests:
```bash
composer test
```

Check types:
```bash
composer test:types
```

Unit tests:
```bash
composer test:unit
```
