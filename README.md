# GoF Design Patterns in PHP

A hands-on implementation of all 23 Gang of Four design patterns in PHP 8.2, with a web UI, CLI runner, and full test coverage.

## Patterns

**Creational (6)**
| Pattern | Description |
|---|---|
| Singleton | Restricts instantiation to a maximum of 10 named instances |
| Factory Method | Creates transport objects via subclass factories |
| Abstract Factory | Produces families of related UI components |
| Builder | Immutable Pizza with fluent builder and validation |
| BuilderGof | Classic GoF builder with interface and reset-on-get |
| Prototype | Deep/shallow cloning of car configurations |

**Structural (7)**
| Pattern | Description |
|---|---|
| Adapter | Bridges an incompatible `AdapteePrinter` to `PrinterInterface` |
| Bridge | Decouples shape abstraction from rendering implementation |
| Composite | File system tree — files and folders treated uniformly |
| Decorator | Stacks coffee condiments on top of a base beverage |
| Facade | Simplifies a SOAP calculator API behind a clean interface |
| Flyweight | Shares forest tree intrinsic state to reduce memory usage |
| Proxy | Caching proxy for SOAP requests with lazy initialization |

**Behavioral (11)**
| Pattern | Description |
|---|---|
| Chain of Responsibility | Emergency call routing across Police, Fire, Ambulance handlers |
| Command | Pizza order with undo support via command history |
| Interpreter | Recipe DSL parser that builds pizza commands from strings |
| Iterator | Book list with sort-by-author / title / year iterators |
| Mediator | Hotel concierge coordinating taxi, flowers, and handyman services |
| Memento | Document editor with versioned save/restore history |
| Observer | Storm alert system notifying schools, airports, and road services |
| State | Pizza oven with Cold → Ready → Overheated state transitions |
| Strategy | List sorter with swappable BubbleSort / QuickSort algorithms |
| Template Method | File writer skeleton with Date and Time concrete variants |
| Visitor | Pizza price calculator and cooking visitor over a component tree |

## Quick Start

```bash
make up    # start Docker (PHP 8.2 + Nginx on localhost:8080)
make down  # stop containers
```

## Usage

**Web UI** — open [http://localhost:8080](http://localhost:8080) to browse and run patterns interactively.

**CLI**
```bash
make list                   # list all available patterns
make demo pattern=Observer  # run a specific pattern demo
make shell                  # open a shell inside the PHP container
make logs                   # tail container logs
```

**Tests**
```bash
make test                   # run all 136 PHPUnit tests
```

Run a single test file:
```bash
docker compose exec php ./vendor/bin/phpunit tests/Behavioral/ObserverTest.php
```

## Pattern Documentation

Each pattern directory contains a detailed `.md` file covering:
- GoF theory and category
- Task specification
- Mermaid UML class diagram
- Step-by-step implementation walkthrough with file/line references
- Execution flow diagram
- Pros and cons

## Stack

- PHP 8.2 (enums, readonly, fibers-ready)
- PHPUnit 11.5
- FastRoute for web routing
- Monolog for logging
- Faker for test data generation
- Docker (PHP-FPM + Nginx)