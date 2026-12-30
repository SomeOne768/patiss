#################################
### Tests & code quality
#################################

.PHONY: phpunit phpunit-functional behat phpstan rector rector-dry php-cs-fixer php-cs-fixer-dry twigcs phparkitect qa-core qa-test qa-full

## Run the PHPUnit test suite (unit)
phpunit:
	$(DOCKER_COMPOSE_EXEC_PHP) php bin/phpunit --colors=always

## Run the PHPUnit functional tests
phpunit-functional:
	$(DOCKER_COMPOSE_EXEC_PHP) php bin/phpunit --colors=always --group functional

## Run the Behat test suite
behat:
	@if [ ! -f service-app/behat.php ]; then echo "file service-app/behat.php not found"; exit 1; fi
	$(DOCKER_COMPOSE_EXEC_PHP) php vendor/bin/behat --config=behat.php --format=progress --strict

## Run PHPStan
phpstan:
	$(DOCKER_COMPOSE_EXEC_PHP) vendor/bin/phpstan analyse --memory-limit=2G

## Run Rector
rector:
	$(DOCKER_COMPOSE_EXEC_PHP) vendor/bin/rector process --memory-limit=2G

## Run Rector in dry mode
rector-dry:
	$(DOCKER_COMPOSE_EXEC_PHP) vendor/bin/rector process --dry-run

## Run PHP-CS-Fixer
php-cs-fixer:
	$(DOCKER_COMPOSE_EXEC_PHP) php vendor/bin/php-cs-fixer fix --allow-risky=yes

## Run PHP-CS-Fixer in dry mode
php-cs-fixer-dry:
	$(DOCKER_COMPOSE_EXEC_PHP) php vendor/bin/php-cs-fixer fix --allow-risky=yes --dry-run --diff

## Run TwigCS on the templates
twigcs:
	$(DOCKER_COMPOSE_EXEC_PHP) vendor/bin/twigcs templates

## Run PHPArkitect (architecture rules)
phparkitect:
	$(DOCKER_COMPOSE_EXEC_PHP) php vendor/bin/phparkitect check

## Full code quality CI (fixers + static analysis)
qa-core: php-cs-fixer rector phpstan phparkitect twigcs

## Full test CI
qa-test: phpunit phpunit-functional behat

## Full QA + tests CI
qa-full: qa-core qa-test
