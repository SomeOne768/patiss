# Stack technique — Patiss

Marketplace de pâtisseries « fait maison » — **Symfony 8.2 / PHP 8.4 / Docker**.
Outillage inspiré du projet HAL (monorepo CCSD), adapté à un service unique (`service-app`).

## Application

- **Symfony 8.2**, PHP 8.4, Twig
- Doctrine ORM + **MySQL 8.0**
- Messenger **async via Redis**
- Conventions de code (contrôlées par PHPArkitect) : controllers `App\*\Action\*Action` avec `#[AsController]`, `*Dto`, `*Enum`, `*Repository` (final, extends `ServiceEntityRepository`), `*Voter`

## Docker (`docker-compose.yml`)

| Service | Rôle |
|---|---|
| `php` | `php:8.4-fpm` custom (gd, redis, xdebug, intl, pdo_mysql, zip, opcache, fileinfo) + composer embarqué |
| `nginx` | `nginx:alpine` + certificats mkcert → `https://patiss.local` (ports 80/443) |
| `mysql` | `mysql:8.0` (port 3306 exposé, healthcheck) |
| `redis` | cache applicatif (`cache.app`) + transport Messenger async — **interne uniquement** (aucun port exposé). Sessions sur fichiers en dev (comme hal) |
| `node` | yarn / webpack encore |
| `phpmyadmin` | UI MySQL (port 8081) |

## Makefiles (modulaires)

- `Makefile.common.mk` — variables compose, couleurs, `make help` automatique
- `Makefile.database.mk` — `wait-mysql`, commandes doctrine, dumps (`dump-generate` / `dump-load`)
- `Makefile.frontend.mk` — `yarn` (`--pure-lockfile`), `yarn-dev`, `yarn-watch`, `yarn-build`, `yarn-add`, `yarn-audit`
- `Makefile.testing.mk` — `phpunit`, `phpunit-functional`, `behat`, `qa-core` / `qa-test` / `qa-full`
- `Makefile.security.mk` — `composer audit`
- `Makefile.extra.mk` — `cache-clear`, `consume-message` (`messenger:consume async`)
- `Makefile.git.mk` — suivi du template `symfony-template`

Commandes principales : `make init`, `make up`, `make down`, `make vendor`, `make qa-full`, `make help`

## Qualité du code

- **PHPStan** level 9 + strict-rules + deprecation-rules + phpstan-symfony/doctrine/phpunit + **type-coverage 97%** (return/param/property)
- **PHP-CS-Fixer** (`@Symfony:risky` + `@PhpCsFixer:risky` + règles custom)
- **Rector** (`withPreparedSets`: deadCode, codeQuality, typeDeclarations + `UP_TO_PHP_84` + early-return custom)
- **TwigCS** sur `templates/`
- **PHPArkitect** sur `src/`

## Tests

- **PHPUnit 12** (groupes unit + `functional`, DAMA DoctrineTestBundle, base `patiss_test` alimentée par le dump)
- **Behat** + Mink BrowserKit

## Frontend

- **Webpack Encore + Yarn** (`--pure-lockfile`), Bootstrap 5, Stimulus, Symfony UX (Turbo, Twig Component, Icons), Sass, TypeScript

## CI

- **GitHub Actions** (`.github/workflows/qa.yml`) :
  - job *code-quality* : cs-fixer `--dry-run`, phpstan, rector `--dry-run`, twigcs, phparkitect
  - job *tests* : services MySQL + Redis, phpunit, phpunit `--group functional`, behat

## Prévu mais pas encore en place

- Déploiement VPS (ansistrano), RabbitMQ, Elasticsearch (recherche d'annonces en v2), Mailpit (mails de dev), Panther (tests E2E), Infection (mutation testing), architecture multi-services
