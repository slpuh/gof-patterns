.PHONY: up down restart shell logs cli test list demo cli-help help

CLI = docker exec gof_patterns_php cli-patterns

up:
	docker-compose up -d

down:
	docker-compose down

restart:
	docker-compose restart

shell:
	docker exec -it gof_patterns_php bash

logs:
	docker-compose logs -f

cli:
	@if [ -z "$(ARGS)" ]; then \
		echo "Usage: make cli ARGS=\"<command>\""; \
		exit 1; \
	fi
	$(CLI) $(ARGS)

list:
	@$(CLI) list

demo:
	@$(CLI) demo $(pattern)

cli-help:
	@$(CLI) help

test:
	docker exec gof_patterns_php vendor/bin/phpunit --testdox


help:
	@echo "Commands:"
	@echo "  make up              - Start"
	@echo "  make down            - Stop"
	@echo "  make restart         - Restart"
	@echo "  make shell           - Enter container"
	@echo "  make logs            - Logs"
	@echo "  make list            - List of patterns"
	@echo "  make demo pattern=X  - Run demo"
	@echo "  make test            - Tests"
