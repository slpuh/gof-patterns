# Паттерн Flyweight

## Загальна теорія GoF

Flyweight (Легковаговик) — структурний патерн, що оптимізує використання пам'яті, розділяючи спільний стан між великою кількістю дрібних об'єктів. Патерн розділяє стан об'єкта на **intrinsic** (внутрішній, спільний, незмінний) і **extrinsic** (зовнішній, унікальний для кожного екземпляра). Спільний стан зберігається в одному об'єкті Flyweight і передається між усіма контекстами за посиланням. Фабрика Flyweight кешує створені об'єкти і повертає існуючий замість створення нового.

---

## Завдання

Напишіть програму, що підтримує роботу з двома типами юнітів комп'ютерної гри (танки і піхота або піхота і кавалерія) так, щоб можна було включати різнорідні юніти в єдиний список (створення армії) і змінювати їхні координати одночасно (переміщення армії). Причому так, щоб важкі дані кожного юніта — текстура і звуки — зберігалися в пам'яті лише один раз для одного типу юнітів.

---

## UML діаграма

```mermaid
classDiagram
    class UnitType {
        -name: string
        -texture: string
        -sound: string
        +__construct(name, texture, sound)
        +render(x, y) string
    }

    class UnitTypeFactory {
        -types: array
        +getType(name, texture, sound) UnitType
        +getTypeCount() int
    }

    class Unit {
        -x: float
        -y: float
        -type: UnitType
        +__construct(x, y, type)
        +move(x, y) void
        +render() string
    }

    class Army {
        -units: Unit[]
        -factory: UnitTypeFactory
        +addUnit(x, y, name, texture, sound) void
        +move(x, y) void
        +render() string
        +showStats() string
    }

    class Demo {
        +run()
    }

    UnitTypeFactory --> UnitType
    Unit --> UnitType
    Army --> Unit
    Army --> UnitTypeFactory
    Demo ..> Army
```

---

## Навіщо потрібен Flyweight?

Проблема: армія з 1000 юнітів. Кожен юніт зберігає ім'я, текстуру і звук. Це рядки вагою в кілобайти. 1000 юнітів × один тип («Піхотинець») = 1000 копій однакових даних.

Без Flyweight: при 10 000 юнітів з 3 типами — 10 000 об'єктів із дублюючими даними про текстури та звуки.

Рішення Flyweight: розділити стан юніта на:
- **Intrinsic** (внутрішній, спільний) — тип, текстура, звук. Зберігається в `UnitType`, один об'єкт на тип.
- **Extrinsic** (зовнішній, унікальний) — координати x, y. Зберігається в кожному `Unit` окремо.

---

## Учасники паттерну

```
«Flyweight» — спільний стан  «Context» — унікальний стан
UnitType (readonly)           Unit
  ├─ $name: string              ├─ $x: float
  ├─ $texture: string           ├─ $y: float
  ├─ $sound: string             └─ $type: UnitType (посилання, не копія!)
  └─ render(x, y): string

«FlyweightFactory» — кеш      «Client»
UnitTypeFactory               Army
  ├─ $types: array (кеш)        ├─ addUnit(x, y, name, texture, sound)
  ├─ getType(...): UnitType      ├─ move(x, y)
  └─ getTypeCount(): int        └─ render(): string
```

---

## Кроки реалізації

### Крок 1 — Flyweight (UnitType)

`UnitType.php:5-14`
```php
readonly class UnitType {
    public function __construct(
        private string $name,
        private string $texture,
        private string $sound,
    ) {}

    public function render(float $x, float $y): string {
        return "Назва: [{$this->name}] | текстура: {$this->texture} | звук: {$this->sound} | координати: ({$x}, {$y})\n";
    }
}
```

`readonly` — гарантія: спільний стан ніколи не змінюється. Координати передаються ззовні.

---

### Крок 2 — Фабрика (кеш Flyweight)

`UnitTypeFactory.php:7-20`
```php
class UnitTypeFactory {
    private array $types = [];

    public function getType(string $name, string $texture, string $sound): UnitType {
        $key = "{$name}_{$texture}_{$sound}";

        if (!isset($this->types[$key])) {
            $this->types[$key] = new UnitType($name, $texture, $sound);  // створюємо один раз
        }

        return $this->types[$key];  // повертаємо існуючий
    }
}
```

Скільки б юнітів не створювали — `UnitType("Піхотинець", ...)` створюється рівно один раз.

---

### Крок 3 — Context (Unit)

`Unit.php:7-20`
```php
class Unit {
    public function __construct(
        private float $x,
        private float $y,
        private readonly UnitType $type,  // посилання на спільний Flyweight
    ) {}

    public function move(float $x, float $y): void { $this->x += $x; $this->y += $y; }
    public function render(): string { return $this->type->render($this->x, $this->y); }
}
```

`Unit` зберігає тільки x, y і посилання на `UnitType` (не копію!). Зміна координат не зачіпає інші юніти того самого типу.

---

### Крок 4 — Економія пам'яті на практиці

`Demo.php` — армія «Танки + піхота»: 2 танки + 6 піхотинців = 8 юнітів.

```
Без Flyweight: 8 об'єктів, у кожного своя текстура і звук.
З Flyweight:   8 об'єктів Unit (тільки x, y) + 2 об'єкти UnitType (Танк + Піхотинець).

$army1->showStats() → "8 юнітів, важких (текстура, звук): 2"
```

При армії 10 000 піхотинців одного типу — все одно 1 об'єкт `UnitType`.

---

## Як все працює / Потік виконання

```
army1->move(10, 5)  // змінює x, y у кожного Unit
│                   // UnitType не чіпається — спільний стан незмінний
└─▶ foreach units: unit->move(10, 5)
      └─▶ $this->x += 10; $this->y += 5;

army1->render()
└─▶ foreach units: unit->render()
      └─▶ $this->type->render($this->x, $this->y)
            └─▶ повертає рядок з ім'ям, текстурою, звуком і поточними координатами
```

Кожен юніт рухається незалежно, попри спільний `UnitType`.

---

## Плюси та мінуси

| + | - |
|---|---|
| Економія пам'яті при великій кількості однотипних об'єктів | Ускладнює код: потрібно розділяти внутрішнє/зовнішнє |
| Швидке створення об'єктів — беремо з кешу | Не можна змінювати intrinsic стан (він спільний) |
| RAM vs CPU компроміс: менше пам'яті, трохи більше пошуку | Потрібна додаткова фабрика для управління кешем |

Застосовувати коли: в пам'яті велика кількість об'єктів із великою часткою однакових даних (ігрові рушії, текстові редактори — буква 'a' це один Flyweight для тисяч символів).