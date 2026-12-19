# PHP Tricky API SDK

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="art/banner-dark.svg">
  <img src="art/banner-light.svg" alt="PHP Tricky API SDK — composer require fkrzski/php-tricky-api-sdk">
</picture>

[![License](https://img.shields.io/packagist/l/fkrzski/php-tricky-api-sdk.svg?style=for-the-badge)](https://packagist.org/packages/fkrzski/php-tricky-api-sdk)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/fkrzski/php-tricky-api-sdk.svg?style=for-the-badge)](https://packagist.org/packages/fkrzski/php-tricky-api-sdk)
[![Total Downloads](https://img.shields.io/packagist/dt/fkrzski/php-tricky-api-sdk.svg?style=for-the-badge)](https://packagist.org/packages/fkrzski/php-tricky-api-sdk)
[![Tests](https://img.shields.io/github/actions/workflow/status/fkrzski/php-tricky-api-sdk/tests.yml?branch=master&label=tests&style=for-the-badge)](https://github.com/fkrzski/php-tricky-api-sdk/actions/workflows/tests.yml)

Framework-agnostic PHP client for the Dead by Daylight game data API at [dbd.tricky.lol](https://dbd.tricky.lol), built on top of [Saloon](https://docs.saloon.dev/) v4.

It powers the Shrine of Secrets on [Dead by Stats](https://deadbystats.eu). It is not affiliated with dbd.tricky.lol, Behaviour Interactive or Dead by Daylight.

- Characters, perks, items with the killer powers, add-ons, offerings, maps, DLCs and the Shrine of Secrets, one connector method each.
- Readonly DTOs with enums for the closed sets, and the entry as the API sent it in `payload`.
- An answer whose shape changed throws, naming the endpoint, the entry and the field.
- Domain exception hierarchy rooted at `TrickyApiException`.
- A User-Agent naming your application and an optional delay between requests.
- Timeouts and opt-in retries on `TrickyConfig`: only a `5xx` or no answer at all is retried.
- Strong types (PHP 8.5, PHPStan max, 100% type coverage).

The package only carries the data. Filling in perk placeholders, cleaning the game's HTML and storing anything stay with the application.

## Requirements

- PHP **8.5+**
- Saloon **4.4+**

## Installation

```bash
composer require fkrzski/php-tricky-api-sdk
```

## Quickstart

```php
use Fkrzski\TrickyApiSdk\TrickyConfig;
use Fkrzski\TrickyApiSdk\TrickyConnector;

$tricky = new TrickyConnector(new TrickyConfig(
    userAgent: 'MyApp/1.0 (+https://example.com)',
    delayBetweenRequests: 1000,
));

foreach ($tricky->perks() as $perk) {
    echo $perk->name, ': ', $perk->description, PHP_EOL;
}
```

Name your client in the User-Agent: the API's owner asks for it.

## Documentation

Full documentation — every endpoint, the DTOs and enums, configuration, the exception hierarchy, faking the API in tests and what SemVer covers — lives at **[docs.fkrzski.dev/php-tricky-api-sdk](https://docs.fkrzski.dev/php-tricky-api-sdk)**.

## License

MIT. See [LICENSE.md](LICENSE.md).
