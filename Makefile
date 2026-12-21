COMPOSE := docker compose

.PHONY: up down build restart logs sh console composer migrate diff fixtures cache-clear

up:
	$(COMPOSE) up -d --build

down:
	$(COMPOSE) down

build:
	$(COMPOSE) build

restart:
	$(COMPOSE) restart

logs:
	$(COMPOSE) logs -f

sh:
	$(COMPOSE) exec php bash

console:
	$(COMPOSE) exec php php bin/console $(cmd)

composer:
	$(COMPOSE) exec php composer $(cmd)

migrate:
	$(COMPOSE) exec php php bin/console doctrine:migrations:migrate --no-interaction

diff:
	$(COMPOSE) exec php php bin/console doctrine:migrations:diff

fixtures:
	$(COMPOSE) exec php php bin/console doctrine:fixtures:load --no-interaction

cache-clear:
	$(COMPOSE) exec php php bin/console cache:clear
