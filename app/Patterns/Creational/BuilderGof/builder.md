# Паттерн Builder (V1 — класичний)

## Загальна теорія GoF

Builder — породжуючий патерн, який відокремлює конструювання складного об'єкта від його представлення, дозволяючи одному і тому ж процесу конструювання створювати різні представлення. GoF описують його через чотири ролі: Builder (інтерфейс кроків), ConcreteBuilder (реалізація), Director (керує порядком кроків) та Product (складний об'єкт). Патерн усуває «телескопічні конструктори» та дозволяє будувати об'єкт крок за кроком з fluent interface.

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
    class PizzaBuilderInterface {
        <<interface>>
        +setDough(dough) PizzaBuilderInterface
        +setSauce(sauce) PizzaBuilderInterface
        +setSize(size) PizzaBuilderInterface
        +addTopping(topping) PizzaBuilderInterface
        +getPizza() Pizza
    }
    class PizzaBuilder {
        -pizza: Pizza
        +__construct()
        -reset() void
        +setDough(dough) PizzaBuilderInterface
        +setSauce(sauce) PizzaBuilderInterface
        +setSize(size) PizzaBuilderInterface
        +addTopping(topping) PizzaBuilderInterface
        +getPizza() Pizza
    }
    class Pizza {
        -dough: string
        -sauce: string
        -size: string
        -toppings: array
        +setDough(dough) void
        +setSauce(sauce) void
        +setSize(size) void
        +addTopping(topping) void
    }

    PizzaBuilderInterface <|.. PizzaBuilder
    PizzaBuilder --> Pizza
```

---

## Навіщо потрібен Builder?

Проблема: об'єкт `Pizza` має багато параметрів (тісто, соус, розмір, топінги).
Конструктор з 10+ аргументами — кошмар: легко переплутати порядок, складно читати,
необов'язкові параметри призводять до телескопічних конструкторів.

Без Builder:
```php
new Pizza('Тонке', 'Томатний', 'Велика', ['Сир', 'Бекон'], null, null, null);
```

Рішення Builder: кроки збирання виносяться в окремі методи, що викликаються ланцюжком.
Будуємо об'єкт поступово, крок за кроком.

---

## Учасники паттерну

```
«PizzaBuilderInterface»        Конкретний будівельник    Продукт
PizzaBuilderInterface          PizzaBuilder              Pizza
  ├─ setDough(string)            └─ зберігає $pizza         ├─ dough
  ├─ setSauce(string)                                        ├─ sauce
  ├─ setSize(string)                                         ├─ size
  ├─ addTopping(string)                                      └─ toppings[]
  └─ getPizza(): Pizza
```

---

## Кроки реалізації

**Крок 1 — Інтерфейс будівельника**

`PizzaBuilderInterface.php:5-11`
```php
interface PizzaBuilderInterface
{
    public function setDough(string $dough): PizzaBuilderInterface;
    public function setSauce(string $sauce): PizzaBuilderInterface;
    public function setSize(string $size): PizzaBuilderInterface;
    public function addTopping(string $topping): PizzaBuilderInterface;
    public function getPizza(): Pizza;
}
```

Кожен метод повертає `PizzaBuilderInterface` — це контракт для fluent interface.

---

**Крок 2 — Конкретний будівельник**

`PizzaBuilder.php:5-48`
```php
class PizzaBuilder implements PizzaBuilderInterface
{
    private Pizza $pizza;

    public function __construct()
    {
        $this->reset();   // ініціалізація порожньої Pizza
    }

    private function reset(): void
    {
        $this->pizza = new Pizza();
    }

    public function setDough(string $dough): PizzaBuilderInterface
    {
        $this->pizza->setDough($dough);
        return $this;   // ланцюжок викликів
    }

    public function getPizza(): Pizza
    {
        $pizza = $this->pizza;
        $this->reset();   // скидаємо для наступної піци!
        return $pizza;
    }
}
```

Ключовий момент: `reset()` у `getPizza()` дозволяє перевикористовувати один builder
для створення кількох об'єктів підряд.

---

**Крок 3 — Використання**

`Demo.php:17-23`
```php
$builder = new PizzaBuilder();

$pizza1 = $builder
    ->setSize('Велика')
    ->setDough('Тонке')
    ->setSauce('Томатний')
    ->addTopping('Сир')
    ->addTopping('Бекон')
    ->getPizza();   // builder скидається, готовий до наступної

$pizza2 = $builder
    ->setSize('Середня')
    ->setDough('Товсте')
    ->setSauce('Барбекю')
    ->addTopping('Ананас')
    ->getPizza();
```

Один builder — кілька піц. Код читається як рецепт.

---

## Як все працює / Потік виконання

```
new PizzaBuilder()
│
└─▶ reset() → $this->pizza = new Pizza()

$builder->setSize('Велика')
  └─▶ $this->pizza->setSize('Велика'); return $this;

->setDough('Тонке')
  └─▶ $this->pizza->setDough('Тонке'); return $this;

->addTopping('Сир')
  └─▶ $this->pizza->addTopping('Сир'); return $this;

->getPizza()
  └─▶ $pizza = $this->pizza;
      $this->reset();          // builder готовий до наступної піци
      return $pizza;
```

---

## Плюси та мінуси

| + | - |
|---|---|
| Читабельний код: будуємо об'єкт крок за кроком | Додатковий клас Builder на кожен об'єкт |
| Гнучкість: можна будувати різні конфігурації одним builder | Надлишковий для простих об'єктів |
| Відокремлює конструкцію від представлення | Незавершений builder може повернути порожній об'єкт |

Застосовувати коли: об'єкт має багато параметрів, частина з яких необов'язкова,
або коли порядок кроків побудови важливий.