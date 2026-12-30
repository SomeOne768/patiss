# Stack technique — Patiss

Marketplace de pâtisseries « fait maison » — **Symfony 8.2 / PHP 8.4 / Docker**.
Outillage inspiré du projet HAL (monorepo CCSD), adapté à un service unique (`service-app`).

## Application

- **Symfony 8.2**, PHP 8.4, Twig (+ TwigCS)
- Doctrine ORM 3 + DBAL 4 + **MySQL 8.0**
- Messenger **async via Redis** (transports `async` et `failed` sur Redis)
- Cache applicatif (`cache.app`) sur **Redis**
- Conventions de code (contrôlées par PHPArkitect) : controllers `App\*\Action\*Action` avec `#[AsController]`, `*Dto`, `*Enum`, `*Repository` (final, extends `ServiceEntityRepository`), `*Voter`

## Docker (`docker-compose.yml`)

| Service | Rôle |
|---|---|
| `php` | `php:8.4-fpm` custom (gd, redis, xdebug désactivé par défaut, intl, pdo_mysql, zip, opcache, fileinfo) + composer embarqué — `XDEBUG_MODE=coverage` pour activer xdebug |
| `nginx` | `nginx:alpine` + certificats mkcert → `https://patiss.local` (ports 80/443) |
| `mysql` | `mysql:8.0` (port 3306 exposé, healthcheck, init SQL dans `docker/mysql/init/`) |
| `redis` | cache + Messenger — **interne uniquement** (aucun port exposé), healthcheck |
| `node` | yarn / webpack encore |
| `phpmyadmin` | UI MySQL (port 8081) |

## Makefiles (modulaires, `make help` pour la liste)

- `Makefile.common.mk` — variables compose, couleurs, `make help` automatique
- `Makefile.database.mk` — `wait-mysql`, création/drop DB via `mysqladmin`, migrations, `dump-generate` / `dump-load` (+ `-test`)
- `Makefile.frontend.mk` — `yarn` (`--pure-lockfile`), `yarn-dev`, `yarn-watch`, `yarn-build`, `yarn-add`, `yarn-audit`, `yarn-check`
- `Makefile.testing.mk` — `phpunit`, `phpunit-functional`, `behat`, outils qualité (phpstan, rector, php-cs-fixer, twigcs, phparkitect), `qa-core` / `qa-test` / `qa-full`
- `Makefile.security.mk` — `security` (`composer audit`)
- `Makefile.extra.mk` — `cache-clear`, `cache-pool-clear`, `consume-message` (`messenger:consume async`)
- `Makefile.git.mk` — suivi du template `symfony-template`

Commandes principales : `make init`, `make up`, `make down`, `make vendor`, `make db-reset`, `make qa-full`, `make help`

## Qualité du code

- **PHPStan** level 9 + strict-rules + deprecation-rules + phpstan-symfony/doctrine/phpunit + **type-coverage 97%** (return/param/property)
- **PHP-CS-Fixer** (`@Symfony:risky` + `@PhpCsFixer:risky` + `@PHP84Migration` + règles custom)
- **Rector** 2.x (`withPreparedSets`: deadCode, codeQuality, typeDeclarations + `PhpVersion::PHP_84`)
- **TwigCS** sur `templates/`
- **PHPArkitect** sur `src/`

## Tests

- **PHPUnit 12** (groupes unit + `functional`, DAMA DoctrineTestBundle, base `patiss_test` alimentée par le dump)
- **Behat 4** (config YAML : `behat.yml` local, `behat.yml.dist` commité) + Mink (driver `symfony`) + friends-of-behat/symfony-extension

## Frontend

- **Webpack Encore + Yarn** (`--pure-lockfile`), Bootstrap 5, Stimulus, Symfony UX 3 (Turbo, Twig Component, Icons), Sass, TypeScript

## CI

- **GitHub Actions** (`.github/workflows/qa.yml`) :
  - job *code-quality* : cs-fixer `--dry-run`, phpstan, rector `--dry-run`, twigcs, phparkitect
  - job *tests* : services MySQL + Redis, création DB test via `mysqladmin`, phpunit, phpunit `--group functional`, behat (`--config=behat.yml.dist`)

## Prévu mais pas encore en place

- Déploiement VPS (ansistrano), RabbitMQ, Elasticsearch (recherche d'annonces en v2), Mailpit (mails de dev), Panther (tests E2E), Infection (mutation testing), architecture multi-services
