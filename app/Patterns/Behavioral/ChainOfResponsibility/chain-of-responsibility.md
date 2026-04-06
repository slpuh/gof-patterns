# Паттерн Chain of Responsibility

## Загальна теорія GoF

Chain of Responsibility (Ланцюжок обов'язків) — поведінковий паттерн, який передає запит по ланцюжку обробників, де кожен обробник самостійно вирішує: обробити запит чи передати далі по ланцюжку. Відправник не знає, хто саме обробить запит, а отримувач — хто надіслав. Паттерн усуває жорстку прив'язку між відправником і отримувачем та дозволяє динамічно змінювати склад і порядок обробників. Застосовується коли заздалегідь невідомо, хто повинен обробити запит, або порядок/склад обробників змінюється динамічно.

---

## Завдання

Написати програму, використовуючи паттерн Chain of Responsibility

- Виклик екстреної служби через єдиний інтерфейс
- Можна викликати:
  - Пожежних
  - Поліцію
  - Медичну допомогу

---

## UML діаграма

```mermaid
classDiagram
    class Handler {
        <<interface>>
        +setNext(handler) Handler
        +handle(request) string
    }
    class AbstractHandler {
        -next: Handler
        +setNext(handler) Handler
        +handle(request) string
    }
    class PoliceHandler {
        +handle(request) string
    }
    class FireHandler {
        +handle(request) string
    }
    class AmbulanceHandler {
        +handle(request) string
    }
    Handler <|.. AbstractHandler
    AbstractHandler <|-- PoliceHandler
    AbstractHandler <|-- FireHandler
    AbstractHandler <|-- AmbulanceHandler
    AbstractHandler --> Handler
```

---

## Навіщо потрібен Chain of Responsibility?

Проблема: приходить запит, і потрібно знайти того, хто його обробить. Якщо робити це в одному місці через `if/elseif` — код перетворюється на звалище умов. Додаси новий тип запиту — знову лізеш у цей клас.

Без CoR ти б писав один великий метод з ланцюжком умов:
```php
if ($issue === 'crime') { ... }
elseif ($issue === 'fire') { ... }
elseif ($issue === 'medical') { ... }
```

Рішення CoR: обробники вишиковуються в ланцюжок. Кожен сам вирішує — обробити запит або передати далі.

---

## Учасники паттерну

```
«Handler» інтерфейс          Конкретні обробники
Handler                      PoliceHandler
  ├─ setNext(Handler)         FireHandler
  └─ handle(array)            AmbulanceHandler

Абстрактний обробник
AbstractHandler
  ├─ setNext() → зберігає наступний, повертає його (для fluent chaining)
  └─ handle()  → передає наступному або кидає виключення
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс Handler

`Handler.php:7-8`
```php
interface Handler {
    public function setNext(Handler $handler): Handler;
    public function handle(array $request): ?string;
}
```

`setNext()` повертає сам переданий обробник — це дозволяє будувати ланцюжок через fluent interface:
```php
$police->setNext($fire)->setNext($ambulance);
```

---

### Крок 2 — AbstractHandler (базова логіка ланцюжка)

`AbstractHandler.php:8-25`
```php
private ?Handler $next = null;

public function setNext(Handler $handler): Handler {
    $this->next = $handler;
    return $handler;  // ключ до fluent chaining
}

public function handle(array $request): ?string {
    if ($this->next !== null) {
        return $this->next->handle($request);  // передаємо далі
    }
    throw new \RuntimeException("Запит не оброблено: ...");  // кінець ланцюга
}
```

Конкретні обробники не думають про ланцюжок — `AbstractHandler` бере це на себе. Вони лише вирішують: мій це запит?

---

### Крок 3 — Конкретні обробники

Кожен обробник перевіряє свій тип запиту. Якщо не його — делегує через `parent::handle()`:

`PoliceHandler.php:9-13`
```php
public function handle(array $request): ?string {
    if ($request['issue'] === 'crime') {
        return "Поліція: виїжджаємо на місце злочину ...";
    }
    return parent::handle($request);  // передаємо наступному в ланцюзі
}
```

`FireHandler` і `AmbulanceHandler` влаштовані ідентично — тільки перевіряють `'fire'` і `'medical'` відповідно.

---

### Крок 4 — Як будується ланцюжок

`Demo.php:13-17`

```php
$police    = new PoliceHandler();
$fire      = new FireHandler();
$ambulance = new AmbulanceHandler();

$police->setNext($fire)->setNext($ambulance);
```

Схема ланцюжка:
```
[Police] ──▶ [Fire] ──▶ [Ambulance] ──▶ (кінець — виключення)
```

`setNext()` повертає переданий об'єкт (`$fire`, потім `$ambulance`),
тому fluent chain будується зліва направо і читається як порядок пріоритетів.

---

### Крок 5 — Як працює обробка запиту

`Demo.php:25-27`: `$police->handle($request)` для кожного запиту

```
Запит 'crime':
$police->handle(['issue' => 'crime', 'level' => 2])
│
└─▶ PoliceHandler::handle()  → 'crime' === 'crime' ✓
      "Поліція: виїжджаємо на місце злочину (рівень небезпеки: 2)"

Запит 'fire':
$police->handle(['issue' => 'fire', 'level' => 3])
│
├─▶ PoliceHandler::handle()  → 'fire' !== 'crime' ✗ → parent::handle()
└─▶ FireHandler::handle()    → 'fire' === 'fire' ✓
      "Пожежна служба: виїжджаємо гасити пожежу (рівень небезпеки: 3)"

Запит 'medical':
$police->handle(['issue' => 'medical', 'level' => 1])
│
├─▶ PoliceHandler::handle()    → ✗ → parent::handle()
├─▶ FireHandler::handle()      → ✗ → parent::handle()
└─▶ AmbulanceHandler::handle() → 'medical' === 'medical' ✓
      "Швидка допомога: виїжджаємо до пацієнта (рівень небезпеки: 1)"

Запит 'flood' (ніхто не обробляє):
$police->handle(['issue' => 'flood', 'level' => 5])
│
├─▶ PoliceHandler    → ✗
├─▶ FireHandler      → ✗
├─▶ AmbulanceHandler → ✗ → parent::handle()
└─▶ AbstractHandler  → next === null → RuntimeException("Запит не оброблено: 'flood'")
```

---

## Плюси та мінуси

```
┌──────────────────────────────────────────────────────────────┬──────────────────────────────────────────────────────────────┐
│                              +                               │                              -                               │
├──────────────────────────────────────────────────────────────┼──────────────────────────────────────────────────────────────┤
│ Новий тип запиту = новий клас, ланцюжок не чіпаємо           │ Запит може не обробитися ніким (треба стежити за кінцем)     │
├──────────────────────────────────────────────────────────────┼──────────────────────────────────────────────────────────────┤
│ Порядок пріоритетів змінюється простою перебудовою ланцюжка  │ Складно дебажити: треба відстежувати весь ланцюг             │
├──────────────────────────────────────────────────────────────┼──────────────────────────────────────────────────────────────┤
│ Кожен обробник нічого не знає про інших                      │ Немає гарантії обробки — якщо забув замкнути ланцюг, втрачаєш│
└──────────────────────────────────────────────────────────────┴──────────────────────────────────────────────────────────────┘
```

Застосовувати коли: заздалегідь невідомо, хто повинен обробити запит, або порядок/склад обробників змінюється динамічно.