# Lemonade CMS Core

[![Tests](https://img.shields.io/github/actions/workflow/status/johnnyxlemonade/cms-core/phpunit.yml?branch=main&label=Tests&logo=githubactions&logoColor=white&labelColor=0f766e)](https://github.com/johnnyxlemonade/cms-core/actions/workflows/phpunit.yml)
[![PHP 8.3–8.6](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?logo=php&logoColor=white)](#requirements)
[![PHPStan](https://img.shields.io/github/actions/workflow/status/johnnyxlemonade/cms-core/phpstan.yml?branch=main&label=PHPStan&logo=php&logoColor=white&labelColor=5b4baf)](https://github.com/johnnyxlemonade/cms-core/actions/workflows/phpstan.yml)
[![License](https://img.shields.io/badge/license-Apache--2.0-green.svg)](LICENSE)

CMS Core provides the shared content lifecycle, canonical URLs and locale-aware
public routing for Lemonade CMS modules. The host supplies public handlers and
renders the responses.

## Features

- Locale resolution, canonical route reservation and request-scoped lookup.
- Shared draft, publication, ownership and audit lifecycle.
- Reusable editor reads and publication scopes for content modules.

## Requirements

- PHP 8.3 or newer, tested on PHP 8.3–8.6.
- Lemonade Framework (`dev-main`).

## Installation

```bash
composer require johnnyxlemonade/cms-core:dev-main
```

Register [CmsCoreServiceProvider](src/CmsCoreServiceProvider.php) and bind
`PublicLocaleRegistryInterface` and `PublicModuleStateResolverInterface` in the host.
Run the host migrations to create the canonical route index.

## Public routing

Register a `PublicCmsRouteHandlerInterface` for each module the host renders.
The route resolver checks the locale, canonical path and module availability.
The handler checks whether the localized record is public.
[PublicCmsRouteResolver::currentRoute()](src/Routing/Cms/PublicCmsRouteResolver.php)
shares the canonical lookup with dispatch.

## Module integration

[CmsContentDefinition](src/Content/CmsContentDefinition.php) configures the root
table, translations and localized paths. Use `rootScope()` for a partition in
a shared root table.

```php
$moduleCode = $definition->getModuleCode();
$rootTable = $definition->getRootTable();
$hasBody = $definition->hasBodyColumns();
$pathPrefix = $definition->routePrefix('cs');
```

- [CmsContentReadModel](src/Content/CmsContentReadModel.php) supplies editor reads,
  owner lookup, translations and tag suggestions. Domain columns come from
  `CmsRoot` and `CmsLocalized` attributes.
- [PublishedContentScope](src/Content/PublishedContentScope.php) supplies the
  shared publication query and canonical language alternatives for routed content.
- [PublishedContentInterface](src/Content/PublishedContentInterface.php) gives
  host renderers one contract for identity, title, locale, canonical URL and SEO
  across CMS Page, Content Types, News, Auction and Rental.
- [PublishedPresentation](src/Content/PublishedPresentation.php) exposes
  editorial display settings and calculates reading time for Content Types,
  News, Auction and Rental. Host views choose how to render those values.
- [CmsContentValueWriter](src/Content/CmsContentValueWriter.php) lets a module
  validate and save its own field values in the existing lifecycle transaction.

## Development

```bash
composer install
composer qa
```

## License

[Apache License 2.0](LICENSE)
