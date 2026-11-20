![https://github.com/nickdnk/openapi-php/actions/workflows/test.yml](https://github.com/nickdnk/openapi-php/actions/workflows/test.yml/badge.svg)

# OpenAPI PHP

Tool used to generate OpenAPI swagger documentation specifications using PHP.

Requires PHP 8.5 or newer.

## Changelog

### 0.7.0

- **PHP 8.5 required.**
- Fixed: a security requirement given as an array of `RequiredSecurityScheme` (an AND-combination, e.g.
  `[RequiredSecurityScheme::forOAuth('OAuth2', ['read']), RequiredSecurityScheme::forAny('ApiKey')]`) wrapped the
  OAuth scopes in an extra array (`{"OAuth2": [["read"]]}`). Scopes are now emitted as a flat string array
  (`{"OAuth2": ["read"], "ApiKey": []}`), on both endpoints and the root document.
- Added: `Parameter::header()` and `Parameter::cookie()` for `in: header` and `in: cookie` parameters. Header
  parameters named `Accept`, `Content-Type` or `Authorization` are ignored by the OpenAPI specification.
- `OpenAPI::addRequiredSecuritySchemes()` now type-hints `RequiredSecurityScheme|array`; an invalid argument raises a
  `TypeError` instead of an `InvalidArgumentException`.
- Typed class constants, `readonly` value-object properties and `#[\Override]` attributes throughout.
- Tests run on PHPUnit 13, failing on any deprecation, notice or warning. Coverage is no longer configured by default:
  run `php vendor/bin/phpunit --coverage-clover build/logs/clover.xml` with Xdebug or PCOV for it.
