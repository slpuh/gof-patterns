# Паттерн Prototype

## Загальна теорія GoF

Prototype — породжуючий патерн, який задає види об'єктів, що створюються, за допомогою екземпляра-прототипу, та створює нові об'єкти шляхом копіювання цього прототипу. GoF описують його як реєстр прототипів, де клонування (`clone`) замінює повну ініціалізацію через конструктор. Патерн особливо корисний, коли створення об'єкта дороге, а об'єкти одного типу відрізняються лише кількома полями.

---

## Завдання

Створіть клас автомобіль, що має три різних попередньо встановлених варіанти (легковий, вантажний та мінівен), що дозволяє змінювати лише поля колір та номер.

Увага — не три класи, а один, просто з трьома попередньо встановленими варіантами.

Метод клон не повинен викликатися з клієнтського коду. Навпаки — мають бути надані методи, що дозволяють створювати різні типи.

---

## UML діаграма

```mermaid
classDiagram
    class CarType {
        <<enumeration>>
        Sedan
        Truck
        Minivan
        +specs() array
    }
    class Car {
        -prototypes: array$
        -carType: CarType
        -engineCapacity: float
        -seats: int
        -cargoCapacity: int
        -color: string
        -licensePlate: string
        -__construct(carType, engineCapacity, seats, cargoCapacity, color, licensePlate)
        -getPrototype(type)$ Car
        -cloneCar() Car
        +__clone()
        +create(type, color, licensePlate)$ Car
        +getColor() string
        +setColor(color) void
        +getLicensePlate() string
        +setLicensePlate(licensePlate) void
        +getCarType() CarType
        +getEngineCapacity() float
        +getSeats() int
        +getCargoCapacity() int
    }

    Car --> CarType
    Car --> Car : clone
```

---

## Навіщо потрібен Prototype?

Проблема: створення об'єкта `Car` вимагає ініціалізації безлічі полів (тип,
об'єм двигуна, кількість місць, вантажопідйомність). Якщо створювати 1000
машин одного типу, щоразу виконувати всю ініціалізацію дорого.

Крім того, конструктор `Car` — private: не можна викликати `new Car()` ззовні.
Потрібен контрольований спосіб створювати об'єкти.

Рішення Prototype: один раз створюємо еталонний об'єкт (прототип), а всі
наступні об'єкти — це клони прототипу зі зміненими унікальними полями.

---

## Учасники паттерну

```
CarType (enum)               Car
  ├─ Sedan                     ├─ $prototypes[]  — реєстр прототипів
  ├─ Truck                     ├─ __construct()  — private
  └─ Minivan                   ├─ getPrototype() — створює/кешує прототип
      └─ specs(): array        ├─ create()       — клонує та налаштовує
                               └─ __clone()      — дозволяє клонування
```

---

## Кроки реалізації

**Крок 1 — Конфігурація типів через enum**

`CarType.php:6-18`
```php
enum CarType: string
{
    case Sedan   = 'Sedan';
    case Truck   = 'Truck';
    case Minivan = 'Minivan';

    public function specs(): array
    {
        return match ($this) {
            self::Sedan   => ['engineCapacity' => 2.0, 'seats' => 5, 'cargoCapacity' => 400],
            self::Truck   => ['engineCapacity' => 5.0, 'seats' => 3, 'cargoCapacity' => 5000],
            self::Minivan => ['engineCapacity' => 3.0, 'seats' => 7, 'cargoCapacity' => 800],
        };
    }
}
```

Enum зберігає конфігурацію типів. Прототип ініціалізується саме з цих `specs`.

---

**Крок 2 — Реєстр прототипів та ліниве ініціювання**

`Car.php:33-46`
```php
private static function getPrototype(CarType $type): Car
{
    if (!isset(self::$prototypes[$type->value])) {
        $specs = $type->specs();
        self::$prototypes[$type->value] = new self(
            carType: $type,
            engineCapacity: $specs['engineCapacity'],
            seats: $specs['seats'],
            cargoCapacity: $specs['cargoCapacity'],
        );
    }

    return self::$prototypes[$type->value];
}
```

Прототип створюється ліниво — лише при першому запиті даного типу.
При наступних запитах береться з кешу `$prototypes[]`.

---

**Крок 3 — Клонування та налаштування**

`Car.php:55-61`
```php
public static function create(CarType $type, string $color = 'white', string $licensePlate = ''): Car
{
    $newCar = self::getPrototype($type)->cloneCar();   // клонуємо прототип
    $newCar->color = $color;                           // встановлюємо унікальні поля
    $newCar->licensePlate = $licensePlate;
    return $newCar;
}
```

Клон отримує все від прототипу (`engineCapacity`, `seats`, `cargoCapacity`),
а унікальні дані (колір, номер) встановлюються після клонування.

`Car.php:53`
```php
public function __clone() { }   // порожній — PHP за замовчуванням робить shallow copy
```

---

**Крок 4 — Використання**

`Demo.php:13-15`
```php
$sedan   = Car::create(CarType::Sedan, 'red', 'AA1234BB');
$truck   = Car::create(CarType::Truck, 'black', 'CC5678DD');
$minivan = Car::create(CarType::Minivan);   // колір за замовчуванням 'white'
```

Конструктор private — не можна написати `new Car()` ззовні.
Єдиний спосіб створити машину — через `Car::create()`.
Це гарантує, що прототип завжди буде коректно ініціалізований.

---

## Як все працює / Потік виконання

```
Car::create(CarType::Sedan, 'red', 'AA1234BB')
│
├─▶ getPrototype(Sedan)                      // беремо з кешу або створюємо
│     └─▶ $prototypes['Sedan'] = new Car(   // ОДИН РАЗ
│               engineCapacity: 2.0,
│               seats: 5,
│               cargoCapacity: 400
│          )
│
└─▶ clone $prototypes['Sedan']              // швидко: копіюємо готовий об'єкт
      └─▶ $newCar->color = 'red'
          $newCar->licensePlate = 'AA1234BB'
```

Ініціалізація з `specs()` відбувається один раз на тип.
Всі наступні машини того ж типу — просто `clone` + кілька присвоєнь.

---

**Private constructor — захист від неправильного використання**

`Car.php:16-31`
```php
private function __construct(
    CarType $carType,
    float   $engineCapacity,
    int     $seats,
    int     $cargoCapacity,
    string  $color = 'white',
    string  $licensePlate = ''
) { ... }
```

```
Ззовні не можна: new Car(...)        — private constructor
Ззовні не можна: clone $car          — метод cloneCar() private
Можна лише:      Car::create(type)   — публічний статичний метод
```

Це статична фабрика + прототип в одному класі.

---

## Плюси та мінуси

| + | - |
|---|---|
| Швидке створення: clone швидше ніж new + повна ініціалізація | Shallow copy може призвести до неочікуваного sharing |
| Ліниве ініціювання прототипів — немає зайвих об'єктів | Треба уважно реалізовувати `__clone()` при вкладених об'єктах |
| Контрольоване створення (private constructor) | Неочевидно: звідки береться стан об'єкта |

Застосовувати коли: створення об'єкта дороге, об'єктів одного типу багато,
і їх конфігурація частково повторюється.