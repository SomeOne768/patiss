#################################
# Colors
#################################
YELLOW := \033[0;33m
GREEN := \033[0;32m
RESET := \033[0m

#################################
# Docker
#################################

ifeq ($(CI),true)
  PHP_EXEC := php
  MYSQL_EXEC := mysql -h 127.0.0.1 -uroot -proot
else
  PHP_EXEC := docker compose exec php
  MYSQL_EXEC := docker compose exec -T mysql
endif

#################################
# Databases
#################################
DB_NAME := patiss
DB_TEST_NAME := patiss_test

#################################
# Dump
#################################
DUMP_DIR := data/fixtures
DUMP_FILE := $(DUMP_DIR)/db.dump.sql

## Wait until MySQL is ready
.PHONY: wait-mysql
wait-mysql:
	@echo "$(YELLOW)Waiting for MySQL to be ready...$(RESET)"
ifeq ($(CI),true)
	@until mysql -h 127.0.0.1 -u root -proot -e "SELECT 1;" >/dev/null 2>&1; do \
		echo "Waiting for MySQL..."; \
		sleep 1; \
	done
else
	@until $(MYSQL_EXEC) mysqladmin ping -h mysql -u root -proot --silent; do \
		sleep 1; \
	done
endif
	@echo "$(GREEN)MySQL is up$(RESET)"

#################################
# Doctrine DEV
#################################
.PHONY: db-drop db-create db-make-migration db-migrate db-reset db-check

## Drop the DEV database (via mysqladmin: doctrine:database:drop fails on DBAL 4 when the db does not exist)
db-drop: wait-mysql
	$(MYSQL_EXEC) mysqladmin -f -u root -proot drop $(DB_NAME) || true

## Create the DEV database
db-create: wait-mysql
	$(MYSQL_EXEC) mysqladmin --default-character-set=utf8mb4 -u root -proot create $(DB_NAME)

## Generate a new migration
db-make-migration: wait-mysql
	$(PHP_EXEC) php bin/console make:migration --no-interaction

## Run the migrations
db-migrate:
	$(PHP_EXEC) php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

## Recreate the DEV database from scratch and load the dump
db-reset: db-drop db-create dump-load

## Validate the Doctrine schema
db-check:
	$(PHP_EXEC) php bin/console doctrine:schema:validate


#################################
# Doctrine TEST
#################################
.PHONY: db-test-drop db-test-create db-test-migrate db-test-reset

## Drop the TEST database
db-test-drop: wait-mysql
	$(MYSQL_EXEC) mysqladmin -f -u root -proot drop $(DB_TEST_NAME) || true

## Create the TEST database
db-test-create: wait-mysql
	$(MYSQL_EXEC) mysqladmin --default-character-set=utf8mb4 -u root -proot create $(DB_TEST_NAME)

## Run the migrations on the TEST database
db-test-migrate:
	$(PHP_EXEC) php bin/console doctrine:migrations:migrate --env=test --no-interaction --allow-no-migration

## Recreate the TEST database from scratch and load the dump
db-test-reset: db-test-drop db-test-create dump-load-test


#################################
# SQL dump
#################################
.PHONY: dump-generate dump-load dump-load-test

## Generate a dump from the DEV database
dump-generate: wait-mysql
	@mkdir -p $(DUMP_DIR)
	@echo "$(YELLOW)Generating dump from DEV database...$(RESET)"
	$(MYSQL_EXEC) mysqldump \
		--default-character-set=utf8mb4 \
		--skip-comments \
		--no-create-db \
		--no-create-info \
		--skip-triggers \
		--ignore-table=$(DB_NAME).doctrine_migration_versions \
		-u root -proot $(DB_NAME) \
		| sed 's/ AUTO_INCREMENT=[0-9]*//g' \
		> $(DUMP_FILE)
	@echo "$(GREEN)Dump generated: $(DUMP_FILE)$(RESET)"

## Load the dump into the DEV database
dump-load: wait-mysql db-drop db-create db-migrate
	@echo "$(YELLOW)Loading dump into DEV database...$(RESET)"
	$(MYSQL_EXEC) mysql -u root -proot $(DB_NAME) < $(DUMP_FILE)
	@echo "$(GREEN)DEV database loaded$(RESET)"

## Load the dump into the TEST database
dump-load-test: wait-mysql db-test-drop db-test-create db-test-migrate
	@echo "$(YELLOW)Loading dump into TEST database...$(RESET)"
	$(MYSQL_EXEC) mysql -u root -proot $(DB_TEST_NAME) < $(DUMP_FILE)
	@echo "$(GREEN)TEST database loaded$(RESET)"
