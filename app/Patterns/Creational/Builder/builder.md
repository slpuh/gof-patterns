# Паттерн Builder (V2 — іммутабельний)

## Загальна теорія GoF

Builder — породжуючий патерн, який відокремлює конструювання складного об'єкта від його представлення, дозволяючи одному і тому ж процесу конструювання створювати різні представлення. V2 — це сучасна варіація: продукт (`Pizza`) є `final` класом з `readonly` полями (іммутабельним), точка входу — статичний метод `Pizza::builder()`, а `build()` виконує валідацію перед створенням об'єкта. Немає інтерфейсу будівельника — немає потреби в кількох реалізаціях.

---

## Завдання

Написати програму, використовуючи патерн Builder.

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
        +AVAILABLE_SIZES: array$
        -dough: string
        -size: string
        -sauce: string
        -toppings: array
        +__construct(dough, size, sauce, toppings)
        +builder()$ PizzaBuilder
        +__toString() string
    }
    class PizzaBuilder {
        -dough: string
        -sauce: string
        -size: string
        -toppings: array
        +makeBase(dough, size) self
        +addSauce(sauce) self
        +addToppings(toppings) self
        +build() Pizza
    }

    Pizza --> PizzaBuilder : builder()
    PizzaBuilder ..> Pizza : build()
```

---

## Навіщо потрібен Builder V2?

Проблема: об'єкт `Pizza` має багато параметрів (тісто, соус, розмір, топінги).
Конструктор з 10+ аргументами — кошмар: легко переплутати порядок, складно читати,
необов'язкові параметри призводять до телескопічних конструкторів.

Без Builder:
```php
new Pizza('Тонке', 'Томатний', 'Велика', ['Сир', 'Бекон'], null, null, null);
```

Рішення Builder V2: кроки збирання виносяться в окремі методи, що викликаються ланцюжком.
Додатково — `Pizza` стає іммутабельною (readonly поля), а `build()` валідує параметри
до створення об'єкта.

---

## Учасники паттерну

```
Продукт (іммутабельний)         Будівельник
Pizza (final)                   PizzaBuilder
  ├─ AVAILABLE_SIZES[]            ├─ makeBase(dough, size)
  ├─ readonly dough               ├─ addSauce(sauce)
  ├─ readonly size                ├─ addToppings(toppings[])
  ├─ readonly sauce               └─ build(): Pizza (з валідацією)
  ├─ readonly toppings[]
  └─ builder(): PizzaBuilder  ← статична точка входу
```

---

## Кроки реалізації

**Крок 1 — Іммутабельний продукт зі статичною фабрикою**

`Pizza.php:5-19`
```php
final class Pizza
{
    public const AVAILABLE_SIZES = ['Маленька', 'Середня', 'Велика'];

    public function __construct(
        private readonly string $dough,
        private readonly string $size,
        private readonly string $sauce,
        private readonly array $toppings
    ) {}

    public static function builder(): PizzaBuilder
    {
        return new PizzaBuilder();
    }
}
```

`final` + `readonly` — після створення об'єкт незмінний.
`Pizza::builder()` — єдина точка входу, наочно показує що ми будуємо піцу.

---

**Крок 2 — Будівельник з валідацією**

`PizzaBuilder.php:34-57`
```php
public function build(): Pizza
{
    if (!$this->dough || !$this->size) {
        throw new InvalidArgumentException("Dough and size are required.");
    }
    if (!in_array($this->size, Pizza::AVAILABLE_SIZES, true)) {
        throw new InvalidArgumentException("Invalid size.");
    }
    if (!$this->sauce) {
        throw new InvalidArgumentException("Sauce supply is required.");
    }
    if (empty($this->toppings)) {
        throw new InvalidArgumentException("You need to add at least one topping.");
    }

    return new Pizza($this->dough, $this->size, $this->sauce, $this->toppings);
}
```

Builder V2 гарантує: об'єкт `Pizza` створюється лише якщо він валідний.
У V1 можна отримати `Pizza` без тіста/соусу — ніхто не перевірить.

---

**Крок 3 — Використання**

`Demo.php:15-19`
```php
$pizza = Pizza::builder()
    ->makeBase('Тонке', 'Маленька')
    ->addSauce('Томатний')
    ->addToppings(['Сир', 'Ананас', 'Бекон'])
    ->build();
```

Запис `Pizza::builder()` наочніше показує, що ми будуємо саме піцу.
Якщо пропустити обов'язковий крок — `build()` кине виняток.

---

## Як все працює / Потік виконання

```
Pizza::builder()
│
└─▶ new PizzaBuilder()     // створюємо будівельника

->makeBase('Тонке', 'Маленька')
  └─▶ $this->dough = 'Тонке'; $this->size = 'Маленька'; return $this;

->addSauce('Томатний')
  └─▶ $this->sauce = 'Томатний'; return $this;

->addToppings(['Сир', 'Ананас', 'Бекон'])
  └─▶ $this->toppings = [...]; return $this;

->build()
  ├─▶ валідація: dough ✓, size ✓ (входить до AVAILABLE_SIZES), sauce ✓, toppings ✓
  └─▶ return new Pizza('Тонке', 'Маленька', 'Томатний', ['Сир', 'Ананас', 'Бекон'])
```

---

## V1 vs V2 — порівняння підходів

| Аспект | V1 (класичний) | V2 (іммутабельний) |
|---|---|---|
| Точка входу | `new PizzaBuilder()` | `Pizza::builder()` |
| Іммутабельність Pizza | ні (setters) | так (readonly) |
| Валідація | ні | у `build()` |
| Перевикористання builder | так (reset після getPizza) | ні (щоразу новий) |
| Інтерфейс будівельника | так (PizzaBuilderInterface) | ні |

---

## Плюси та мінуси

| + | - |
|---|---|
| Читабельний код: будуємо об'єкт крок за кроком | Додатковий клас Builder на кожен об'єкт |
| Гнучкість: можна будувати різні конфігурації | Надлишковий для простих об'єктів |
| Валідація в `build()` — неможливо створити некоректний об'єкт | Щоразу потрібен новий builder (не можна перевикористати) |
| Іммутабельність Pizza — безпечно передавати між компонентами | — |

Застосовувати коли: об'єкт має багато параметрів, потрібна валідація при створенні,
і важлива незмінність об'єкта після побудови.