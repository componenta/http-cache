# Development integration

HTTP Cache 2.x requires PHP 8.5.13+, Componenta Config 4, HTTP 2, Router 4 and Clock 1.2+ within 1.x or Clock 2. The PHP floor includes the native trait callable scope and visibility fix in PHP 8.5.13.

## Current integration graph

CI resolves each pinned source using the branch alias declared by that package. The remaining graph uses compatible stable packages, including Config 4, MIME Type Detector 2 and Pipeline 1.1.1+ within 1.x.

| Package | Source branch | Declared version line | Revision |
|---|---|---|---|
| `componenta/di` | `main` | `6.0.x-dev` | [`e203077d1204`](https://github.com/componenta/di/commit/e203077d12048936f078d37d1cf3badd661e1716) |
| `componenta/router` | `refactor/unified-application-build-2026-11-27` | `4.0.x-dev` | [`f301881758ee`](https://github.com/componenta/router/commit/f301881758eecfb848af50324064d6efc5016f99) |
| `componenta/middleware-factory` | `refactor/middleware-factory-audit` | `3.0.x-dev` | [`26ceaa1c615f`](https://github.com/componenta/middleware-factory/commit/26ceaa1c615f491023842c6cb8ebc41c8f60988e) |
| `componenta/http` | `refactor/http-primitives-v2` | `2.0.x-dev` | [`a1a4bf0b2885`](https://github.com/componenta/http/commit/a1a4bf0b2885dbc6953a7569d48a8a4ca7f65532) |
| `componenta/responder` | `compat/mimetype-detector-v3` | `2.1.x-dev` | [`cea7ffc0c7ed`](https://github.com/componenta/http-responder/commit/cea7ffc0c7ed096c2085281e6f6ff475e58713f2) |

Publication requires the compatible stable HTTP, Router, Middleware Factory and DI releases, including their transitive dependencies. Pipeline 1.1.1 is already released.

The preparation script validates source revisions, names and declared branch aliases and creates `.composer-development.json`. Its source and release constraints are listed in the [dependency inventory](../.github/development-dependencies.json).

## Reproduce the integration

From a fresh package checkout with PHP 8.5.13+ and Composer 2:

```bash
mkdir -p .development-dependencies
git clone --branch main https://github.com/componenta/di.git .development-dependencies/di
git -C .development-dependencies/di switch -C main e203077d12048936f078d37d1cf3badd661e1716
git clone --branch refactor/unified-application-build-2026-11-27 https://github.com/componenta/router.git .development-dependencies/router
git -C .development-dependencies/router switch -C refactor/unified-application-build-2026-11-27 f301881758eecfb848af50324064d6efc5016f99
git clone --branch refactor/middleware-factory-audit https://github.com/componenta/middleware-factory.git .development-dependencies/middleware-factory
git -C .development-dependencies/middleware-factory switch -C refactor/middleware-factory-audit 26ceaa1c615f491023842c6cb8ebc41c8f60988e
git clone --branch refactor/http-primitives-v2 https://github.com/componenta/http.git .development-dependencies/http
git -C .development-dependencies/http switch -C refactor/http-primitives-v2 a1a4bf0b2885dbc6953a7569d48a8a4ca7f65532
git clone --branch compat/mimetype-detector-v3 https://github.com/componenta/http-responder.git .development-dependencies/http-responder
git -C .development-dependencies/http-responder switch -C compat/mimetype-detector-v3 cea7ffc0c7ed096c2085281e6f6ff475e58713f2
php .github/scripts/prepare-development.php
composer validate --strict
COMPOSER=.composer-development.json composer update --no-interaction --prefer-dist
COMPOSER=.composer-development.json composer validate --strict
composer check
COMPOSER=.composer-development.json composer audit
```

Quality uses the exact official PHP 8.5.13 image by digest and the current PHP 8.5 image with lowest and highest dependencies. Release verification uses the tracked public manifest and requires the compatible stable dependency graph.

The callback specification and its native tests remain mandatory. PHP 8.5 introduced constant-expression callback syntax; [PHP 8.5.13](https://www.php.net/ChangeLog-8.php#8.5.13) fixes the trait callable scope and visibility behavior. Native closure persistence is not part of this feature.
