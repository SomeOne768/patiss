#################################
### Security
#################################

.PHONY: security

## Check the PHP dependencies for known security vulnerabilities
security:
	$(DOCKER_COMPOSE_EXEC_PHP) composer audit
