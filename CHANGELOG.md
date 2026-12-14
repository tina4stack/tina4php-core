# Changelog

## [2.0.23] - 2026-12-14

### Fixed
- Set default database types before scanning globals so core no longer starts route discovery during bootstrap. Application overrides are preserved.

## [2.0.21] - 2026-03-14

### Changed
- Cleaned up autoload configuration


## [2.0.21] - 2026-03-14

### Added
- Added MIT LICENSE file, GitHub Actions CI workflow, phpunit.xml

### Changed
- Removed redundant classmap autoloading (PSR-4 only)
- Added PHP >= 8.1 requirement to composer.json
