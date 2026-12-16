# Changelog

## 2.0.1 - 2026-12-16

### Package Metadata

- Added package authors and support contacts and clarified the Composer package description.

## 2.0.0 - 2026-12-16

### Compatibility

- Updated the Lemonade Framework requirement to `^2.0` for the coordinated ecosystem release.

## 1.1.0 - 2026-12-07

### Added

- Added configurable canonical URL support and per-module title length limits to content definitions.
- Added `CmsCanonicalRouteBaseProvider` for dynamic canonical route bases prepared by content modules.
- Added active canonical route lookup for relation-based public paths.

### Changed

- The shared content lifecycle now retries the complete transaction after deadlocks and SQLSTATE
  `40001`, preserving rollback, audit, events and after-commit behavior.
- Canonical route reservation now accepts prepared dynamic base paths while retaining the existing
  collision and path validation rules.

### CI/CD Security

- Pinned external GitHub Actions to verified commit SHAs, disabled persisted checkout credentials in
  read-only workflows and added Dependabot updates for GitHub Actions.

### Development Dependencies

- Pinned PHPStan to `2.4.0`.

### Documentation

- Documented dynamic route bases, optional canonical URLs and configurable title limits.
- Added a security policy for the current stable release and private vulnerability reporting.
