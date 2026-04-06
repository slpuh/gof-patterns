# Паттерн Visitor

## Загальна теорія GoF

Visitor (Відвідувач) — поведінковий паттерн, який дозволяє додавати нові операції до ієрархії класів, не змінюючи самі класи. Операція виноситься в окремий клас-відвідувач, а кожен елемент ієрархії лише «приймає» відвідувача через метод `accept()`. Ключова механіка — double dispatch: вибір конкретного методу визначається одночасно типом елемента і типом відвідувача. Застосовується коли структура об'єктів стабільна, а операції над нею часто змінюються або додаються.

---

## Завдання

Написати програму, використовуючи паттерн Visitor

- Готуємо піцу
- За кастомним рецептом від користувача, що містить:
  - Сир
  - Бекон
  - Ананаси
  - Гриби
  - Морепродукти

---

## UML діаграма

```mermaid
classDiagram
    class PizzaElement {
        <<interface>>
        +accept(visitor) void
    }
    class PizzaVisitor {
        <<interface>>
        +visitPizza(element) void
        +visitBase(element) void
        +visitSauce(element) void
        +visitToppings(element) void
    }
    class Pizza {
        -name: string
        -size: string
        -elements: array
        +accept(visitor) void
        +getName() string
        +getSize() string
    }
    class Base {
        -base: string
        -price: float
        +accept(visitor) void
        +getBase() string
        +getPrice() float
    }
    class Sauce {
        -sauce: string
        -price: float
        +accept(visitor) void
        +getSauce() string
        +getPrice() float
    }
    class Toppings {
        -toppings: array
        -price: float
        +accept(visitor) void
        +getToppings() array
        +getPrice() float
    }
    class CalculatePriceVisitor {
        -total: float
        +visitPizza(element) void
        +visitBase(element) void
        +visitSauce(element) void
        +visitToppings(element) void
        +getTotal() float
    }
    class CookPizzaVisitor {
        -pizza: string
        +visitPizza(element) void
        +visitBase(element) void
        +visitSauce(element) void
        +visitToppings(element) void
        +getRecipe() string
    }
    PizzaElement <|.. Pizza
    PizzaElement <|.. Base
    PizzaElement <|.. Sauce
    PizzaElement <|.. Toppings
    PizzaVisitor <|.. CalculatePriceVisitor
    PizzaVisitor <|.. CookPizzaVisitor
    Pizza --> PizzaElement
```

---

## Навіщо потрібен Visitor?

Проблема: є ієрархія об'єктів (Pizza, Base, Sauce, Toppings), і потрібно додавати нові операції
над ними, не чіпаючи самі класи.

Без Visitor ти б додавав методи `calculatePrice()` і `cook()` прямо в кожен клас.
Додаш 10 нових операцій — кожен клас роздується.

Рішення Visitor: операції виносяться в окремі класи-«відвідувачі». Об'єкти тільки «приймають» відвідувача.

---

## Учасники паттерну

```
«Element» інтерфейс          «Visitor» інтерфейс
PizzaElement                 PizzaVisitor
  └─ accept(visitor)           ├─ visitPizza(Pizza)
                               ├─ visitBase(Base)
                               ├─ visitSauce(Sauce)
                               └─ visitToppings(Toppings)

Конкретні елементи           Конкретні відвідувачі
Pizza                        CalculatePriceVisitor
Base                         CookPizzaVisitor
Sauce
Toppings
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс Element

`PizzaElement.php:7`
```php
interface PizzaElement {
    public function accept(PizzaVisitor $visitor): void;
}
```

Кожен елемент структури повинен вміти прийняти відвідувача. Це єдина вимога до елементів.

---

### Крок 2 — Інтерфейс Visitor

`PizzaVisitor.php:7-10`
```php
interface PizzaVisitor {
    public function visitPizza(Pizza $element): void;
    public function visitBase(Base $element): void;
    public function visitSauce(Sauce $element): void;
    public function visitToppings(Toppings $element): void;
}
```

Для кожного типу елемента — свій метод `visitXxx()`. Це важливо: відвідувач знає про конкретні типи, а не про абстрактний `PizzaElement`.

---

### Крок 3 — Конкретні елементи

Листові елементи (Base, Sauce, Toppings) просто викликають відповідний `visitXxx` на собі:

`Base.php:22-25`
```php
public function accept(PizzaVisitor $visitor): void {
    $visitor->visitBase($this);  // "я — Base, виклич visitBase"
}
```

Pizza — складений елемент (Composite). Вона викликає відвідувача для себе, а потім рекурсивно проходить по всіх вкладених елементах:

`Pizza.php:22-27`
```php
public function accept(PizzaVisitor $visitor): void {
    $visitor->visitPizza($this);       // спочатку себе
    foreach ($this->elements as $element) {
        $element->accept($visitor);    // потім дітей
    }
}
```

---

### Крок 4 — Double Dispatch (ключова механіка)

Це найважливіше для розуміння паттерну. PHP (як і більшість мов) використовує single dispatch — метод обирається за типом одного об'єкта.

Visitor реалізує double dispatch через два послідовних виклики:

```
1. $margherita->accept($cookVisitor)
   │  PHP дивиться на тип $margherita → клас Pizza
   │  викликає Pizza::accept()
   │
   └─▶ 2. $visitor->visitPizza($this)
          PHP дивиться на тип $visitor → клас CookPizzaVisitor
          викликає CookPizzaVisitor::visitPizza()
```

Підсумок: потрібний метод відвідувача обирається одночасно за типом елемента І за типом відвідувача. Без паттерну це було б неможливо без `instanceof`.

---

### Крок 5 — Конкретні відвідувачі

`CalculatePriceVisitor` — накопичує ціну:

`CalculatePriceVisitor.php:8-26`
```php
private float $total = 0;

public function visitBase(Base $element): void    { $this->total += $element->getPrice(); }
public function visitSauce(Sauce $element): void  { $this->total += $element->getPrice(); }
public function visitToppings(Toppings $element): void { $this->total += $element->getPrice(); }
public function visitPizza(Pizza $element): void  {} // у Pizza немає своєї ціни
```

`CookPizzaVisitor` — збирає рядок-рецепт:

`CookPizzaVisitor.php:10-29`
```php
public function visitPizza(Pizza $element): void {
    $this->pizza .= "Назва: {$element->getName()}\n";
}
public function visitBase(Base $element): void {
    $this->pizza .= "Основа: {$element->getBase()}\n";
}
// ...
```

---

### Крок 6 — Як все працює в Demo

`Demo.php:15-27`

```
$margherita->accept($cookVisitor)
│
├─▶ CookPizzaVisitor::visitPizza($margherita)   → "Назва: Маргарита\nРозмір: Велика\n"
├─▶ Base::accept($cookVisitor)
│     └─▶ CookPizzaVisitor::visitBase($base)   → "Основа: Тісто\n"
├─▶ Sauce::accept($cookVisitor)
│     └─▶ CookPizzaVisitor::visitSauce($sauce) → "Соус: Томатний\n"
└─▶ Toppings::accept($cookVisitor)
      └─▶ CookPizzaVisitor::visitToppings(...)  → "Додатки: Сир моцарела, Помідор\n"
```

---

## Плюси та мінуси

```
┌──────────────────────────────────────────────────────────────┬────────────────────────────────────────────────────────┐
│                              +                               │                           -                            │
├──────────────────────────────────────────────────────────────┼────────────────────────────────────────────────────────┤
│ Нова операція = новий клас-відвідувач, елементи не чіпаємо   │ Додати новий тип елемента = змінити всіх відвідувачів  │
├──────────────────────────────────────────────────────────────┼────────────────────────────────────────────────────────┤
│ Всі операції одного роду згруповані в одному класі           │ Порушує інкапсуляцію: відвідувач викликає гетери       │
├──────────────────────────────────────────────────────────────┼────────────────────────────────────────────────────────┤
│ Відвідувач може накопичувати стан між візитами               │ Складніше читати: потік виконання стрибає між класами  │
└──────────────────────────────────────────────────────────────┴────────────────────────────────────────────────────────┘
```

Застосовувати коли: структура об'єктів стабільна, а операції над нею часто змінюються або додаються.

---

## Чому ми створили окремий клас Pizza?

Причин дві:

### 1. У Pizza є власні дані

Pizza зберігає `name` і `size` — це дані самої піци, не її інгредієнтів. `CookPizzaVisitor` використовує їх:

`CookPizzaVisitor.php:25-29`
```php
public function visitPizza(Pizza $element): void {
    $this->pizza .= "Назва: {$element->getName()}\n";
    $this->pizza .= "Розмір: {$element->getSize()}\n";
}
```

Якщо прибрати клас Pizza, ці дані нікуди покласти.

### 2. Pizza — це Composite (паттерн всередині паттерну)

Pizza реалізує `PizzaElement` і містить інші `PizzaElement`. Це Composite pattern:

`Pizza.php:22-27`
```php
public function accept(PizzaVisitor $visitor): void {
    $visitor->visitPizza($this);          // обробляє себе
    foreach ($this->elements as $element) {
        $element->accept($visitor);       // делегує дітям
    }
}
```

Саме Pizza відповідає за обхід структури. Вона знає, в якому порядку відвідати інгредієнти. Без неї цю логіку довелося б виносити в Demo або в кожного відвідувача — що порушило б принцип єдиної відповідальності.

### Підсумок

Якби Pizza не реалізовувала `PizzaElement`:

```php
// Довелося б робити так в Demo — відвідувач не знає порядку
$base->accept($visitor);
$sauce->accept($visitor);
$toppings->accept($visitor);

// Замість цього:
// Pizza сама знає свою структуру
$margherita->accept($visitor);
```

Pizza інкапсулює структуру (які елементи і в якому порядку), а відвідувач інкапсулює операцію над нею.