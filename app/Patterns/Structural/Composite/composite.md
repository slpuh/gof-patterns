# Паттерн Composite

## Загальна теорія GoF

Composite (Компоновщик) — структурний патерн, який дозволяє будувати деревовидні структури з об'єктів і працювати з одиночними об'єктами (листями) та їхніми контейнерами (гілками) однаково. Патерн вводить єдиний компонентний інтерфейс, який реалізують і Leaf, і Composite, завдяки чому клієнт не перевіряє тип об'єкта через `instanceof`. Операція, викликана на корені дерева, рекурсивно поширюється на всі вузли. Типові застосування — файлові системи, UI-дерева, організаційні структури.

---

## Завдання

Створіть дерево об'єктів, що дозволяє інкрементувати та декрементувати значення цілого поля по всіх нижчих елементах дерева.

---

## UML діаграма

```mermaid
classDiagram
    class Component {
        <<interface>>
        +increment() void
        +decrement() void
    }

    class Leaf {
        -value: int
        +__construct(value: int)
        +increment() void
        +decrement() void
        +getValue() int
    }

    class Composite {
        -children: Component[]
        +add(child: Component) void
        +increment() void
        +decrement() void
    }

    class Demo {
        +run()
    }

    Component <|.. Leaf
    Component <|.. Composite
    Composite --> Component
    Demo ..> Component
```

---

## Навіщо потрібен Composite?

Проблема: є об'єкти двох видів — одиночні (Leaf) і складові (Composite, містить дочірні об'єкти). Клієнт хоче працювати з ними однаково, не перевіряючи тип через `instanceof`.

Без Composite: клієнт пише `if ($node instanceof Composite) { ... }` — код знає про внутрішню структуру дерева.

Рішення Composite: `Leaf` і `Composite` реалізують один інтерфейс. Клієнт викликає операцію на корені — вона рекурсивно поширюється по всьому дереву.

---

## Учасники паттерну

```
«Component» інтерфейс       «Leaf» — листовий вузол
Component                   Leaf implements Component
  ├─ increment(): void         ├─ $value: int
  └─ decrement(): void         ├─ increment() → $value++
                               ├─ decrement() → $value--
«Composite» — гілка          └─ getValue(): int
Composite implements Component
  ├─ $children: Component[]
  ├─ add(Component): void
  ├─ increment() → делегує дітям
  └─ decrement() → делегує дітям
```

---

## Кроки реалізації

### Крок 1 — Компонентний інтерфейс

`Component.php:5-9`
```php
interface Component {
    public function increment(): void;
    public function decrement(): void;
}
```

Єдиний контракт для листів і гілок. Клієнт працює тільки з цим інтерфейсом.

---

### Крок 2 — Лист (Leaf)

`Leaf.php:7-22`
```php
class Leaf implements Component {
    public function __construct(private int $value = 0) {}

    public function increment(): void { $this->value++; }
    public function decrement(): void { $this->value--; }
    public function getValue(): int   { return $this->value; }
}
```

Лист виконує операцію над собою. Ніякої рекурсії, ніяких дітей.

---

### Крок 3 — Складовий вузол (Composite)

`Composite.php:7-25`
```php
class Composite implements Component {
    private array $children = [];

    public function add(Component $child): void {
        $this->children[] = $child;
    }

    public function increment(): void {
        foreach ($this->children as $child) {
            $child->increment();  // рекурсія — child може бути Leaf або Composite
        }
    }

    public function decrement(): void {
        foreach ($this->children as $child) {
            $child->decrement();
        }
    }
}
```

`Composite` не знає, `Leaf` чи `Composite` його діти — він просто делегує.

---

### Крок 4 — Побудова дерева та робота з ним

`Demo.php` — дерево:
```
root (Composite)
  ├─ leaf1 (5)
  ├─ leaf2 (10)
  └─ branch (Composite)
       ├─ leaf3 (3)
       └─ leaf4 (17)
```

---

## Як все працює / Потік виконання

```
root->increment()   // виклик на корені...
│                   // ...рекурсивно доходить до кожного листа:
├─▶ leaf1: 5 → 6
├─▶ leaf2: 10 → 11
├─▶ branch->increment()
│     ├─▶ leaf3: 3 → 4
│     └─▶ leaf4: 17 → 18

root->decrement()  // аналогічно у зворотному напрямку
```

Клієнт викликає одну операцію на корені — дерево обходиться само.

---

## Плюси та мінуси

| + | - |
|---|---|
| Клієнт однаково працює з листами і деревами | Спільний інтерфейс може не мати сенсу для Leaf |
| Легко додавати нові типи компонентів | Складно обмежити типи допустимих дочірніх вузлів |
| Рекурсивні структури (дерева) будуються природньо | Продуктивність: обхід всього дерева щоразу |

Застосовувати коли: потрібно представити ієрархію «частина-ціле» і працювати з листами та вузлами однаково (файлові системи, UI-дерева, організаційні структури).