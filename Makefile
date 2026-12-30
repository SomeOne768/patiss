include Makefile.common.mk
include Makefile.database.mk
include Makefile.frontend.mk
include Makefile.testing.mk
include Makefile.security.mk
include Makefile.extra.mk
include Makefile.git.mk
-include Makefile.local.mk

#################################
### Docker
#################################

.PHONY: up down pull build clean start stop restart logs

## Up the containers (force recreate)
up:
	$(DOCKER_COMPOSE) up -d --force-recreate --remove-orphans

## Down the containers
down:
	$(DOCKER_COMPOSE) down

## Down the containers and remove the volumes
clean:
	$(DOCKER_COMPOSE) down --volumes

## Pull the images
pull:
	$(DOCKER_COMPOSE) pull

## Build the containers
build: pull
	$(DOCKER_COMPOSE) build

## Start the containers (without recreate)
start:
	$(DOCKER_COMPOSE) up -d

## Stop the containers
stop:
	$(DOCKER_COMPOSE) stop

## Restart the containers
restart: down up

## Follow the containers logs
logs:
	$(DOCKER_COMPOSE) logs -f

#################################
### Initialization
#################################

## Full project initialization: pull, build, up, install deps, load the db dump
init: pull build up vendor dump-load

#################################
### Composer
#################################

.PHONY: composer vendor vendor-validate

## Run a composer command (ex: make composer cmd="require vendor/pkg")
composer:
	$(DOCKER_COMPOSE_EXEC_PHP) composer $(cmd)

## Install the PHP dependencies and build the frontend assets
vendor:
	$(DOCKER_COMPOSE_EXEC_PHP) composer install --prefer-dist --no-interaction
	$(MAKE) yarn yarn-dev

## Validate the composer.json file
vendor-validate:
	$(DOCKER_COMPOSE_EXEC_PHP) composer validate --strict --profile
