# Паттерн Decorator

## Загальна теорія GoF

Decorator (Декоратор) — структурний патерн, який дозволяє динамічно додавати об'єктам нову поведінку, загортаючи їх в об'єкти-обгортки. Декоратор реалізує той самий інтерфейс, що й вихідний об'єкт, тому клієнт не відрізняє обгортку від оригіналу. Декоратори можна вкладати один в одного довільним чином, формуючи ланцюжок. Це гнучка альтернатива підкласам: замість 2ⁿ комбінацій підкласів — n незалежних декораторів.

---

## Завдання

Написати програму, використовуючи патерн Decorator.

- Готуємо піцу
- За кастомним рецептом від користувача, що містить у різних поєднаннях:
  - Сир
  - Бекон
  - Ананаси
  - Гриби
  - Морепродукти

---

## UML діаграма

```mermaid
classDiagram
    class Pizza {
        <<interface>>
        +price() float
        +description() string
        +getIngredients() array
    }

    class PizzaBase {
        +price() float
        +description() string
        +getIngredients() array
    }

    class PizzaDecorator {
        #pizza: Pizza
        +__construct(pizza: Pizza)
        +price() float
        +description() string
        +getIngredients() array
    }

    class CheeseDecorator {
        +price() float
        +description() string
        +getIngredients() array
    }

    class BaconDecorator {
        +price() float
        +description() string
        +getIngredients() array
    }

    class MushroomsDecorator {
        +price() float
        +description() string
        +getIngredients() array
    }

    class SeafoodDecorator {
        +price() float
        +description() string
        +getIngredients() array
    }

    class PineappleDecorator {
        +price() float
        +description() string
        +getIngredients() array
    }

    Pizza <|.. PizzaBase
    Pizza <|.. PizzaDecorator
    PizzaDecorator --> Pizza
    PizzaDecorator <|-- CheeseDecorator
    PizzaDecorator <|-- BaconDecorator
    PizzaDecorator <|-- MushroomsDecorator
    PizzaDecorator <|-- SeafoodDecorator
    PizzaDecorator <|-- PineappleDecorator
```

---

## Навіщо потрібен Decorator?

Проблема: є базова піца, до якої можна додавати топінги (сир, бекон, гриби, морепродукти, ананаси) у будь-яких комбінаціях. Наслідування не підходить: 5 топінгів дають 2⁵ = 32 можливих підкласи.

Без Decorator: або один «монолітний» клас з прапорами `hasCheese`, `hasBacon`..., або вибух підкласів. Обидва варіанти негнучкі.

Рішення Decorator: кожен топінг — обгортка, що реалізує той самий інтерфейс `Pizza`. Декоратори ланцюжком загортають базовий об'єкт, додаючи свою поведінку.

---

## Учасники паттерну

```
«Component» інтерфейс        «ConcreteComponent» — базова піца
Pizza                        PizzaBase implements Pizza
  ├─ price(): float             ├─ price() → 99.99
  ├─ description(): string      ├─ description() → 'Основа для піци'
  └─ getIngredients(): array    └─ getIngredients() → ['тісто', 'томатний соус']

«Decorator» — базова обгортка   «ConcreteDecorators»
PizzaDecorator implements Pizza  CheeseDecorator    (+59.99, моцарела, фета, пармезан)
  └─ тримає $pizza: Pizza        BaconDecorator     (+49.99, бекон, грудинка)
                                 MushroomsDecorator (+49.99, печериці)
                                 SeafoodDecorator   (+109.99, креветки, мідії, кальмари)
                                 PineappleDecorator (+89.99, ананаси)
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс компонента

`Pizza.php:5-10`
```php
interface Pizza {
    public function price(): float;
    public function description(): string;
    public function getIngredients(): array;
}
```

Базовий контракт — однаковий для `PizzaBase` і всіх декораторів.

---

### Крок 2 — Базовий декоратор

`PizzaDecorator.php:5-20`
```php
class PizzaDecorator implements Pizza {
    public function __construct(
        protected Pizza $pizza  // посилання на об'єкт, що загортається
    ) {}

    public function price(): float       { return $this->pizza->price(); }
    public function description(): string { return $this->pizza->description(); }
    public function getIngredients(): array { return $this->pizza->getIngredients(); }
}
```

За замовчуванням просто делегує. Конкретні декоратори перевизначають потрібні методи.

---

### Крок 3 — Конкретний декоратор

`CheeseDecorator.php:5-18`
```php
class CheeseDecorator extends PizzaDecorator {
    public function price(): float {
        return $this->pizza->price() + 59.99;   // додаємо до ціни бази
    }
    public function description(): string {
        return $this->pizza->description() . ' + сир';  // розширюємо опис
    }
    public function getIngredients(): array {
        return array_merge($this->pizza->getIngredients(), ['моцарела', 'фета', 'пармезан']);
    }
}
```

Патерн: виклик `$this->pizza->метод()` + власна добавка. Кожен декоратор додає одне.

---

### Крок 4 — Ланцюжок декораторів

`Demo.php` (замовлення 2):
```php
$pizza = new PizzaBase();                        // 99.99, [тісто, томатний соус]
$pizza = new CheeseDecorator($pizza);            // +59.99, +[моцарела, фета, пармезан]
$pizza = new BaconDecorator($pizza);             // +49.99, +[бекон, грудинка]
$pizza = new MushroomsDecorator($pizza);         // +49.99, +[печериці]

$pizza->price()       // 99.99 + 59.99 + 49.99 + 49.99 = 258.96
$pizza->description() // "Основа для піци + сир + бекон + гриби"
```

---

## Як все працює / Потік виконання

```
MushroomsDecorator::price()
  └─▶ BaconDecorator::price()
        └─▶ CheeseDecorator::price()
              └─▶ PizzaBase::price() → 99.99
```

---

### Крок 5 — Довільні комбінації

`Demo.php` (замовлення 3):
```php
$pizza = new PizzaBase();
$pizza = new SeafoodDecorator($pizza);   // морепродукти
$pizza = new PineappleDecorator($pizza); // ананаси
```

Ті самі класи, інший порядок — інший результат. Без жодного нового класу.

---

## Плюси та мінуси

| + | - |
|---|---|
| Комбінації поведінок без наслідування | Багато маленьких об'єктів — складніше налагоджувати |
| Додаємо/прибираємо обов'язки в runtime | Порядок декораторів впливає на результат |
| Принцип єдиної відповідальності: кожен топінг окремо | Складніше видалити конкретний декоратор з ланцюжка |

Застосовувати коли: потрібно гнучко додавати поведінку об'єктам без вибуху підкласів. Класичний приклад — Java IO Streams (`BufferedInputStream` загортає `FileInputStream`).