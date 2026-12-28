SHELL = /bin/sh

DOCKER					= docker
DOCKER_COMPOSE				= docker compose
DOCKER_COMPOSE_EXEC			= $(DOCKER_COMPOSE) exec
DOCKER_COMPOSE_RUN			= $(DOCKER_COMPOSE) run --rm --remove-orphans
DOCKER_COMPOSE_EXEC_PHP		= $(DOCKER_COMPOSE_EXEC) php
DOCKER_COMPOSE_EXEC_PHP_CONSOLE	= $(DOCKER_COMPOSE_EXEC_PHP) bin/console
YARN					= $(DOCKER_COMPOSE) run --rm -u root node yarn

NEW_DOCKER_COMPOSE_ENABLED	:= $(shell which docker compose)

ifdef NEW_DOCKER_COMPOSE_ENABLED
	DOCKER_COMPOSE = docker compose
endif

ifndef CI_JOB_ID
	GREEN  := $(shell tput -Txterm setaf 2)
	YELLOW := $(shell tput -Txterm setaf 3)
	WHITE  := $(shell tput -Txterm setaf 7)
	RESET  := $(shell tput -Txterm sgr0)
	TARGET_MAX_CHAR_NUM=30
endif

ifdef CI_JOB_ID
	DOCKER_COMPOSE_EXEC = $(DOCKER_COMPOSE) exec -T
endif

help::
	@awk '/^[-a-zA-Z_0-9]+:/ { \
		helpMessage = match(lastLine, /^## (.*)/); \
		if (helpMessage) { \
			helpCommand = substr($$1, 0, index($$1, ":") - 1); helpMessage = substr(lastLine, RSTART + 3, RLENGTH); \
			printf "  ${YELLOW}%-$(TARGET_MAX_CHAR_NUM)s${RESET} ${GREEN}%s${RESET}\n", helpCommand, helpMessage; \
		} \
		isTopic = match(lastLine, /^###/); \
		if (isTopic) { printf "\n%s\n", $$1; } \
	} { lastLine = $$0 }' $(MAKEFILE_LIST)

.DEFAULT_GOAL := help
