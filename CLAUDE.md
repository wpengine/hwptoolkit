# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Build & Development Commands

This is a pnpm monorepo (v10.20.0+, Node >=18). Install dependencies from root:
```
pnpm install
```

### Root-level commands
- `pnpm dev` - Start development environment
- `pnpm stop` - Stop all running services
- `pnpm clean` - Clean all build artifacts and Docker containers
- `pnpm changeset` - Create changesets for versioning
- `pnpm reformat:md` - Format markdown files with remark

### Plugin development (run from plugin directory)
PHP linting and analysis:
- `composer check-cs` - Run PHPCS
- `composer fix-cs` - Auto-fix with PHPCBF
- `composer phpstan` - Run PHPStan static analysis
- `composer php:psalm` - Run Psalm type checking

PHP testing:
- `composer test` - Run all tests (unit + e2e)
- `composer test:unit:coverage` - Run unit tests with coverage
- `composer qa` - Run full QA suite

E2E testing (requires wp-env):
- `pnpm wp-env start` - Start local WordPress environment
- `pnpm test:e2e` - Run Playwright E2E tests
- `pnpm test:e2e:debug` - Run E2E tests in debug mode
- `pnpm wp-env stop` - Stop WordPress environment

## Architecture

### Monorepo Structure
- `packages/` - NPM packages (TypeScript/JS)
- `plugins/` - WordPress plugins (PHP) - each has own composer.json
- `examples/` - Framework-specific examples (Next.js, Astro, Nuxt, etc.)
- `docs/` - Documentation following Diátaxis framework

### Key Plugins
- **hwp-previews** - Headless preview configuration (PHP 7.4+)
- **wpgraphql-webhooks** - Webhook subscriptions for WPGraphQL
- **wpgraphql-logging** - WPGraphQL request logging (PHP 8.1.2+)

### Code Organization
- PSR-4 autoloading in plugins (`src/` maps to namespace)
- Tests in `tests/unit/`, `tests/functional/`, `tests/integration/`
- Codeception for PHP integration testing
- Playwright for E2E browser testing

## Commit Convention

Uses Conventional Commits. PR titles must use these prefixes:
- `feat:` - New features
- `fix:` - Bug fixes
- `docs:` - Documentation changes
- `chore:` - Maintenance/refactoring
- `test:` - Test additions/changes
- `ci:` - CI configuration
- `build:` - Build system changes
- `perf:` - Performance improvements
- `refactor:` - Code refactoring
- `style:` - Formatting changes
- `revert:` - Reverts previous commit
- `release:` - Release PRs

## CI Requirements

PRs trigger automatic checks:
- PHPCS with WordPress/VIP coding standards
- PHPStan static analysis
- Codeception tests (matrix: PHP 8.1-8.3, WP 6.5-6.8)
- Playwright E2E tests (when .wp-env.json exists)
