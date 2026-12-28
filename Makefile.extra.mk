#################################
### Extra tools
#################################

.PHONY: cache-clear cache-pool-clear consume-message

## Clear the Symfony cache
cache-clear:
	$(DOCKER_COMPOSE_EXEC_PHP_CONSOLE) cache:clear

## Clear all the cache pools
cache-pool-clear:
	$(DOCKER_COMPOSE_EXEC_PHP_CONSOLE) cache:pool:clear --all

## Consume the async Messenger transport (redis)
consume-message:
	$(DOCKER_COMPOSE_EXEC_PHP_CONSOLE) messenger:consume async --all
