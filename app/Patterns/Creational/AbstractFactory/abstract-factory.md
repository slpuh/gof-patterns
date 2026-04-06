# Паттерн Abstract Factory

## Загальна теорія GoF

Abstract Factory — породжуючий патерн, який надає інтерфейс для створення сімейств пов'язаних або залежних об'єктів, не специфікуючи їх конкретних класів. GoF описують його як абстракцію над групою фабрик, що виробляють сумісні продукти. Ключова відмінність від Factory Method: Abstract Factory оперує цілим сімейством продуктів, гарантуючи їх спільне використання.

---

## Завдання

Написати програму, використовуючи патерн Abstract Factory.

- Кафе, що спеціалізується на декількох національних кухнях
- Кожна кухня містить традиційні страви
- Готуємо комплексні обіди — для японської, американської та української кухні

---

## UML діаграма

```mermaid
classDiagram
    class LunchFactory {
        <<interface>>
        +createFirstCourse() FirstCourseInterface
        +createSecondDish() SecondDishInterface
        +createDessert() FinalCourseInterface
    }
    class FirstCourseInterface {
        <<interface>>
        +createSoup() string
    }
    class SecondDishInterface {
        <<interface>>
        +createMainCourse() string
    }
    class FinalCourseInterface {
        <<interface>>
        +createDessert() string
    }
    class AmericanLunch {
        +createFirstCourse() FirstCourseInterface
        +createSecondDish() SecondDishInterface
        +createDessert() FinalCourseInterface
    }
    class UkrainianLunch {
        +createFirstCourse() FirstCourseInterface
        +createSecondDish() SecondDishInterface
        +createDessert() FinalCourseInterface
    }
    class JapanLunch {
        +createFirstCourse() FirstCourseInterface
        +createSecondDish() SecondDishInterface
        +createDessert() FinalCourseInterface
    }
    class AmericanFirstCourse
    class UkrainianFirstCourse
    class JapanFirstCourse
    class AmericanSecondDish
    class UkrainianSecondDish
    class JapanSecondDish
    class AmericanFinalCourse
    class UkrainianFinalCourse
    class JapanFinalCourse

    LunchFactory <|.. AmericanLunch
    LunchFactory <|.. UkrainianLunch
    LunchFactory <|.. JapanLunch
    FirstCourseInterface <|.. AmericanFirstCourse
    FirstCourseInterface <|.. UkrainianFirstCourse
    FirstCourseInterface <|.. JapanFirstCourse
    SecondDishInterface <|.. AmericanSecondDish
    SecondDishInterface <|.. UkrainianSecondDish
    SecondDishInterface <|.. JapanSecondDish
    FinalCourseInterface <|.. AmericanFinalCourse
    FinalCourseInterface <|.. UkrainianFinalCourse
    FinalCourseInterface <|.. JapanFinalCourse
    AmericanLunch ..> AmericanFirstCourse
    AmericanLunch ..> AmericanSecondDish
    AmericanLunch ..> AmericanFinalCourse
    UkrainianLunch ..> UkrainianFirstCourse
    UkrainianLunch ..> UkrainianSecondDish
    UkrainianLunch ..> UkrainianFinalCourse
    JapanLunch ..> JapanFirstCourse
    JapanLunch ..> JapanSecondDish
    JapanLunch ..> JapanFinalCourse
```

---

## Навіщо потрібен Abstract Factory?

Проблема: потрібно створювати сімейства пов'язаних об'єктів (перша страва, друга страва, десерт),
причому всі об'єкти одного сімейства мають поєднуватися між собою.

Без Abstract Factory ти б просто писав `new AmericanSoup()`, `new AmericanSteak()` напряму.
Додаси нову кухню — доведеться змінювати код скрізь, де створюються страви.

Рішення Abstract Factory: створюється інтерфейс-фабрика, яка вміє створювати
всі об'єкти сімейства. Клієнтський код працює лише з інтерфейсом, не знаючи
конкретних класів.

---

## Учасники паттерну

```
«LunchFactory» інтерфейс       Конкретні фабрики
LunchFactory                   AmericanLunch
  ├─ createFirstCourse()        UkrainianLunch
  ├─ createSecondDish()         JapanLunch
  └─ createDessert()

Продуктові інтерфейси          Конкретні продукти
FirstCourseInterface           AmericanFirstCourse  (Clam Chowder)
SecondDishInterface            UkrainianFirstCourse (Борщ)
FinalCourseInterface           JapanFirstCourse     (Місо суп)
                               ... та інші (9 класів продуктів)
```

---

## Кроки реалізації

**Крок 1 — Інтерфейс фабрики**

`LunchFactory.php:5-11`
```php
interface LunchFactory
{
    public function createFirstCourse(): FirstCourseInterface;
    public function createSecondDish(): SecondDishInterface;
    public function createDessert(): FinalCourseInterface;
}
```

Фабрика оголошує три методи — по одному на кожен тип продукту сімейства.
Типи, що повертаються — інтерфейси, а не конкретні класи.

---

**Крок 2 — Продуктові інтерфейси**

`FirstCourseInterface.php:5-8`
```php
interface FirstCourseInterface
{
    public function createSoup(): string;
}
```

Аналогічно `SecondDishInterface::createMainCourse()` та `FinalCourseInterface::createDessert()`.
Клієнтський код знає лише про ці інтерфейси, не про конкретні страви.

---

**Крок 3 — Конкретна фабрика**

`AmericanLunch.php:5-21`
```php
class AmericanLunch implements LunchFactory
{
    public function createFirstCourse(): FirstCourseInterface
    {
        return new AmericanFirstCourse();   // Clam Chowder
    }
    public function createSecondDish(): SecondDishInterface
    {
        return new AmericanSecondDish();    // Steak
    }
    public function createDessert(): FinalCourseInterface
    {
        return new AmericanFinalCourse();   // Cheesecake
    }
}
```

`UkrainianLunch` створює Борщ / Вареники / Сирники.
`JapanLunch` створює Місо суп / Суші / Мочі.
Всередині кожної фабрики — лише об'єкти одного сімейства.

---

**Крок 4 — Клієнтський код**

`Demo.php:13-25`
```php
$lunches = [
    'Ukrainian' => new UkrainianLunch(),
    'American'  => new AmericanLunch(),
    'Japanese'  => new JapanLunch(),
];

foreach ($lunches as $name => $lunch) {
    $lunch->createFirstCourse()->createSoup();
    $lunch->createSecondDish()->createMainCourse();
    $lunch->createDessert()->createDessert();
}
```

Demo працює лише через інтерфейси `LunchFactory`, `FirstCourseInterface` тощо.
Можна передати будь-яку фабрику — код не зміниться.

---

## Як все працює / Потік виконання

```
Відмінність від Factory Method

Factory Method: один продукт, один метод createXxx() — делегування підкласам.
Abstract Factory: сімейство продуктів, кілька методів — гарантія сумісності.

Factory Method — про "який підклас створити".
Abstract Factory — про "яке сімейство створити повністю".
```

---

## Плюси та мінуси

| + | - |
|---|---|
| Гарантує сумісність продуктів всередині сімейства | Додати новий тип продукту = змінювати всі фабрики |
| Нове сімейство = новий клас фабрики, код не чіпаємо | Багато класів навіть для простої логіки |
| Ізолює конкретні класи продуктів від клієнта | Складніше читати: треба відслідковувати весь ланцюжок |

Застосовувати коли: система має працювати з кількома сімействами об'єктів,
і продукти одного сімейства мають використовуватися разом.