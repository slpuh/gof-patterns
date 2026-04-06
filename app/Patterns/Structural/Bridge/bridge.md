# Паттерн Bridge

## Загальна теорія GoF

Bridge (Міст) — структурний патерн, який відокремлює абстракцію від реалізації так, щоб вони могли змінюватися незалежно одна від одної. Замість побудови однієї великої ієрархії класів патерн розділяє її на дві окремі: ієрархію абстракцій і ієрархію реалізацій, пов'язаних «мостом» через посилання. Це усуває комбінаторний вибух класів при розширенні обох вимірів системи. На відміну від Adapter, Bridge проектується заздалегідь, а не виправляє несумісність після факту.

---

## Завдання

Розширюємо та змінюємо програму кафе, використовуючи патерн Bridge.

- Готуємо страву певної кухні
- Перша, друга, третя страва та десерт

---

## UML діаграма

```mermaid
classDiagram
    class LunchInterface {
        <<interface>>
        +createFirstCourse() string
        +createSecondCourse() string
        +createFinalCourse() string
    }

    class UkrainianFood {
        +createFirstCourse() string
        +createSecondCourse() string
        +createFinalCourse() string
    }

    class JapaneseFood {
        +createFirstCourse() string
        +createSecondCourse() string
        +createFinalCourse() string
    }

    class AmericanFood {
        +createFirstCourse() string
        +createSecondCourse() string
        +createFinalCourse() string
    }

    class Dish {
        <<abstract>>
        #lunch: LunchInterface
        +__construct(lunch: LunchInterface)
        +cook() string
        +serve() string
    }

    class FirstCourse {
        +cook() string
        +serve() string
    }

    class SecondCourse {
        +cook() string
        +serve() string
    }

    class FinalCourse {
        +cook() string
        +serve() string
    }

    LunchInterface <|.. UkrainianFood
    LunchInterface <|.. JapaneseFood
    LunchInterface <|.. AmericanFood
    Dish <|-- FirstCourse
    Dish <|-- SecondCourse
    Dish <|-- FinalCourse
    Dish --> LunchInterface
```

---

## Навіщо потрібен Bridge?

Проблема: є ієрархія «страв» (`FirstCourse`, `SecondCourse`, `FinalCourse`) і ієрархія «кухонь» (`Ukrainian`, `Japanese`, `American`). Якщо об'єднувати їх наслідуванням, отримаємо `UkrainianFirstCourse`, `JapaneseFirstCourse`... — комбінаторний вибух класів.

Без Bridge при додаванні нової кухні потрібно створювати N нових класів (по одному на кожен тип страви). При додаванні нової страви — M нових класів.

Рішення Bridge: розділити ієрархії. Абстракція (страва) тримає посилання на реалізацію (кухня) через інтерфейс. Будь-яка страва × будь-яка кухня без нових класів.

---

## Учасники паттерну

```
«Abstraction» — ієрархія страв    «Implementation» — ієрархія кухонь
Dish (abstract)                   LunchInterface
  ├─ FirstCourse                    ├─ UkrainianFood
  ├─ SecondCourse                   ├─ JapaneseFood
  └─ FinalCourse                    └─ AmericanFood

Dish тримає посилання $lunch: LunchInterface — це і є «міст».
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс реалізації

`LunchInterface.php:5-10`
```php
interface LunchInterface {
    public function createFirstCourse(): string;
    public function createSecondCourse(): string;
    public function createFinalCourse(): string;
}
```

Кожна кухня знає, що готувати на першу, другу страву і десерт.

---

### Крок 2 — Конкретні реалізації (кухні)

```
UkrainianFood повертає: Борщ / Вареники / Сирники
JapaneseFood  повертає: Місо суп / Суші / Моті
AmericanFood  повертає: Клем чаудер / Стейк / Чізкейк
```

Кожен клас незалежний. Додати нову кухню = один новий клас, без торкання страв.

---

### Крок 3 — Абстракція (страви)

`Dish.php:5-11`
```php
abstract class Dish {
    public function __construct(
        protected LunchInterface $lunch
    ) {}

    abstract public function cook(): string;
    abstract public function serve(): string;
}
```

`Dish` не знає, що саме готується — він делегує `$lunch`.

---

### Крок 4 — Конкретні абстракції

`FirstCourse.php:13-20`
```php
public function cook(): string {
    return 'Варимо першу страву: ' . $this->lunch->createFirstCourse();
}
public function serve(): string {
    return 'Подаємо ' . $this->lunch->createFirstCourse() . ' в глибокій тарілці';
}
```

`SecondCourse` делегує `createSecondCourse()` — подає в плоскій тарілці. `FinalCourse` делегує `createFinalCourse()` — подає в десертному посуді.

---

### Крок 5 — Використання (міст у дії)

`Demo.php:12-40`
```php
$ukrainianFirst = new FirstCourse(new UkrainianFood());  // український борщ
$japaneseFirst  = new FirstCourse(new JapaneseFood());   // японський місо суп
$americanFirst  = new FirstCourse(new AmericanFood());   // американський чаудер

// Вся японська кухня через одну реалізацію:
$japanese = new JapaneseFood();
new FirstCourse($japanese);   // Місо суп
new SecondCourse($japanese);  // Суші
new FinalCourse($japanese);   // Моті
```

Одна реалізація (`JapaneseFood`) використовується трьома різними абстракціями без змін.

---

## Як все працює / Потік виконання

```
new FirstCourse(new JapaneseFood())
  └─▶ cook()
        └─▶ $this->lunch->createFirstCourse()
              └─▶ JapaneseFood::createFirstCourse() → "Місо суп"
        └─▶ повертає: "Варимо першу страву: Місо суп"

  └─▶ serve()
        └─▶ $this->lunch->createFirstCourse()
              └─▶ JapaneseFood::createFirstCourse() → "Місо суп"
        └─▶ повертає: "Подаємо Місо суп в глибокій тарілці"
```

---

## Ключова відмінність від Adapter

**Adapter** — виправляє несумісність вже існуючих класів. **Bridge** — проектується заздалегідь, щоб обидві ієрархії розвивалися незалежно.

---

## Плюси та мінуси

| + | - |
|---|---|
| Немає комбінаторного вибуху: N + M класів замість N × M | Ускладнює структуру при простій ієрархії |
| Реалізацію можна змінювати в runtime (`$dish->lunch = ...`) | Потрібно заздалегідь передбачити точку розділення |
| Принцип відкритості: нові кухні і страви — без змін | Два рівні абстракції — складніше читати |

Застосовувати коли: потрібно незалежно розширювати дві ортогональні ієрархії.