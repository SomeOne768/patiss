#################################
# Extra tools
#################################
cache-clear:
	$(DOCKER_COMPOSE_EXEC_PHP) php bin/console cache:clear

cache-pool-clear:
	$(DOCKER_COMPOSE_EXEC_PHP) php bin/console c:p:c --all

synchro:
	$(DOCKER_COMPOSE_EXEC_PHP) php bin/console app:sync-ha

consume-message:
	$(DOCKER_COMPOSE_EXEC_PHP) bin/console messenger:consume --all