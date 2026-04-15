DOCKER_COMP = docker compose
PHP_CONTAINER = $(DOCKER_COMP) exec php
COMPOSER = $(PHP_CONTAINER) composer

build:
	@$(DOCKER_COMP) build --pull --no-cache

up:
	@$(DOCKER_COMP) up --detach

stop:
	@$(DOCKER_COMP) stop

composer-install:
	@$(COMPOSER) install

composer-update:
	@$(COMPOSER) update

test:
	@$(PHP_CONTAINER) vendor/bin/phpunit tests

bash:
	@$(PHP_CONTAINER) bash

-include Makefile.override
