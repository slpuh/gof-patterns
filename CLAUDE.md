# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

All commands run inside Docker containers via Make:

```bash
make up                    # Start Docker (PHP 8.2 FPM + Nginx on port 8080)
make down                  # Stop containers
make test                  # Run all PHPUnit tests (testdox output)
make list                  # List all available patterns via CLI
make demo pattern=Factory  # Run a specific pattern demo
make shell                 # Enter PHP container shell
make logs                  # View container logs
```

Run a single test file:
```bash
docker compose exec php ./vendor/bin/phpunit tests/Behavioral/ObserverTest.php
```

## Architecture

This repo implements all 23 GoF design patterns in PHP 8.2, organized by category:

```
app/Patterns/
├── Creational/   — Singleton, Factory, FactoryMethod, AbstractFactory, Builder, Prototype
├── Behavioral/   — Observer, Strategy, Command, State, Iterator, Visitor, Mediator,
│                   Memento, ChainOfResponsibility, Interpreter, TemplateMethod
└── Structural/   — Adapter, Bridge, Composite, Decorator, Facade, Flyweight, Proxy
```

Each pattern directory contains:
- Implementation classes (interfaces, abstract classes, concrete implementations)
- `Demo.php` — runnable example showing the pattern in use
- `README.md` — explanation of the pattern

Routing is handled by FastRoute in `public/index.php` (web) and `public/cli.php` (CLI). Controllers in `app/Controllers/` render views from `app/Views/`. `app/Helpers/PatternHelper.php` uses reflection to auto-discover patterns.

## Conventions

- **Namespaces:** `App\Patterns\{Category}\{Pattern}` for implementations, `Tests\{Category}` for tests
- **Strings in demos/views:** Ukrainian (not Russian)
- **PHP interfaces used:** SPL interfaces preferred where applicable (e.g., `SplSubject`/`SplObserver` for Observer, `SplObjectStorage` for collections)
- **Enums** used for state values (e.g., `AlertLevel`, `TrafficLightState`)
- **Demo output:** Ukrainian-language console output showing pattern behavior step by step