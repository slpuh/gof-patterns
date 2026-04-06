# Паттерн Factory Method

## Загальна теорія GoF

Factory Method — породжуючий патерн, який визначає інтерфейс для створення об'єкта, але дозволяє підкласам вирішувати, який клас інстанціювати. GoF описують його як делегування відповідальності за створення об'єктів підкласам через абстрактний «фабричний метод». Базовий клас (Creator) містить логіку використання продукту, а конкретні підкласи — логіку його створення.

---

## Завдання

Написати програму, використовуючи патерн Factory Method.

- Піч для приготування їжі
- Готує різні страви залежно від параметрів, що надходять

---

## UML діаграма

```mermaid
classDiagram
    class Oven {
        <<abstract>>
        #temperature: int
        #time: int
        +cook(parameter) string
        +setTemperature(temp) void
        +setTime(time) void
        #createDish(parameter) DishInterface*
    }
    class DishInterface {
        <<interface>>
        +prepare() string
        +bake(temperature, time) string
        +serve() string
    }
    class PizzaOven {
        #createDish(parameter) DishInterface
    }
    class CakeOven {
        #createDish(parameter) DishInterface
    }
    class GooseOven {
        #createDish(parameter) DishInterface
    }
    class Pizza {
        +prepare() string
        +bake(temperature, time) string
        +serve() string
    }
    class Cake {
        +prepare() string
        +bake(temperature, time) string
        +serve() string
    }
    class Goose {
        +prepare() string
        +bake(temperature, time) string
        +serve() string
    }

    Oven <|-- PizzaOven
    Oven <|-- CakeOven
    Oven <|-- GooseOven
    DishInterface <|.. Pizza
    DishInterface <|.. Cake
    DishInterface <|.. Goose
    PizzaOven ..> Pizza
    CakeOven ..> Cake
    GooseOven ..> Goose
    Oven --> DishInterface
```

---

## Навіщо потрібен Factory Method?

Проблема: є піч (Oven), яка вміє готувати. Але що саме пекти —
піцу, торт чи гуску — має вирішувати конкретна піч, а не базовий клас.

Без Factory Method довелося б писати умови у базовому класі:
```php
if ($type === 'pizza') { $dish = new Pizza(); }
elseif ($type === 'cake') { $dish = new Cake(); }
```

Додаси нову страву — доведеться змінювати базовий клас. Це порушує Open/Closed.

Рішення Factory Method: базовий клас оголошує абстрактний метод `createDish()`.
Кожен підклас реалізує його по-своєму, створюючи потрібний об'єкт.

---

## Учасники паттерну

```
«Creator» абстрактний клас     «Product» інтерфейс
Oven                            DishInterface
  ├─ cook(string): string          ├─ prepare(): string
  └─ createDish(string)*           ├─ bake(temp, time): string
                                   └─ serve(): string

Конкретні Creator-и             Конкретні продукти
PizzaOven  (250°C, 15 хв)       Pizza
CakeOven   (180°C, 40 хв)       Cake
GooseOven  (200°C, 120 хв)      Goose

* — фабричний метод
```

---

## Кроки реалізації

**Крок 1 — Інтерфейс продукту**

`DishInterface.php:5-9`
```php
interface DishInterface
{
    public function prepare(): string;
    public function bake(int $temperature, int $time): string;
    public function serve(): string;
}
```

Всі страви реалізують цей контракт. Базовий клас `Oven` знає лише про `DishInterface`.

---

**Крок 2 — Абстрактний Creator з фабричним методом**

`Oven.php:5-26`
```php
abstract class Oven
{
    protected int $temperature = 180;
    protected int $time = 30;

    abstract protected function createDish(string $parameter): DishInterface;

    public function cook(string $parameter): string
    {
        $dish = $this->createDish($parameter);    // виклик фабричного методу
        $result .= $dish->prepare() . "\n";
        $result .= $dish->bake($this->temperature, $this->time) . "\n";
        $result .= $dish->serve() . "\n";
        return $result;
    }
}
```

`cook()` — це шаблонний алгоритм. Він не знає, яка саме страва створюється.
`createDish()` — фабричний метод, відповідальність за створення делегується підкласу.

---

**Крок 3 — Конкретні Creator-и**

`PizzaOven.php:5-16`
```php
class PizzaOven extends Oven
{
    public function __construct()
    {
        $this->temperature = 250;   // піцу печемо гарячіше
        $this->time = 15;
    }

    protected function createDish(string $parameter): DishInterface
    {
        return new Pizza($parameter);   // тут і тільки тут створюється Pizza
    }
}
```

`CakeOven` створює `Cake` при 180°C за 40 хвилин.
`GooseOven` створює `Goose` при 200°C за 120 хвилин.
Кожен підклас інкапсулює: що створити + за яких умов готувати.

---

**Крок 4 — Використання**

`Demo.php:13-23`
```php
$ovens = [
    new PizzaOven(),
    new CakeOven(),
    new GooseOven(),
];
$params = ['Pepperoni', 'Chocolate', 'Christmas'];

foreach ($ovens as $i => $oven) {
    $oven->cook($params[$i]);   // cook() той самий, створює різні страви
}
```

Клієнтський код працює з `Oven` (абстракцією), а не з конкретними класами страв.
Хочеш додати `FishOven` — створюєш новий клас, існуючий код не чіпаєш.

---

## Як все працює / Потік виконання

```
$oven->cook('Pepperoni')          // викликаємо у PizzaOven
│
└─▶ createDish('Pepperoni')       // PizzaOven::createDish → new Pizza('Pepperoni')
      │
      └─▶ $dish->prepare()        // Pizza::prepare()
          $dish->bake(250, 15)    // Pizza::bake()
          $dish->serve()          // Pizza::serve()
```

`cook()` не мінявся. Поведінка змінилася через `createDish()` у підкласі.
Це і є суть Factory Method: hook для зміни логіки створення.

---

## Плюси та мінуси

| + | - |
|---|---|
| Додати новий продукт = новий підклас, не чіпаючи базовий | Ієрархія росте: на кожен продукт свій Creator |
| Позбавляє від умовних операторів при створенні об'єктів | Надлишковий якщо створення об'єкта просте |
| Creator і Product можна розширювати незалежно | Потрібне успадкування, не завжди доречне |

Застосовувати коли: базовий клас не знає заздалегідь, об'єкти яких класів
потрібно створювати, і хоче делегувати це рішення підкласам.