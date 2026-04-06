# Паттерн Strategy

## Загальна теорія GoF

Strategy — поведінковий паттерн, який визначає сімейство алгоритмів, інкапсулює кожен з них і робить їх взаємозамінними. Паттерн дозволяє змінювати алгоритм незалежно від клієнтів, які його використовують. Застосовують коли є кілька варіантів поведінки, які відрізняються лише деталями реалізації, або коли потрібна можливість перемикання між алгоритмами в рантаймі без зміни коду контексту.

---

## Завдання

Написати програму з використанням паттерну Strategy.

- Сортувальник списку
- Стратегії:
  - Бульбашкове сортування
  - Швидке сортування

---

## UML діаграма

```mermaid
classDiagram
    class SortStrategyInterface {
        <<interface>>
        +sort(array): array
    }
    class BubbleSort {
        +sort(array): array
    }
    class QuickSort {
        +sort(array): array
    }
    class ListSorter {
        -SortStrategyInterface strategy
        +__construct(SortStrategyInterface)
        +setStrategy(SortStrategyInterface): void
        +sort(array): array
    }

    BubbleSort ..|> SortStrategyInterface
    QuickSort ..|> SortStrategyInterface
    ListSorter --> SortStrategyInterface
```

---

## Навіщо потрібен Strategy?

Проблема: є клас ListSorter, який сортує дані. Алгоритмів сортування кілька
(Bubble, Quick, Merge тощо), і потрібно вміти перемикатися між ними в рантаймі,
не змінюючи самого ListSorter.

Без Strategy: ListSorter містить if/switch на назву алгоритму. Додаєш новий
алгоритм — змінюєш клас. Тестуєш алгоритми окремо — неможливо.

Розв'язок Strategy: кожен алгоритм виноситься в окремий клас, що реалізує
спільний інтерфейс. ListSorter зберігає стратегію і делегує їй роботу.
Алгоритм можна замінити ззовні в будь-який момент.

---

## Учасники паттерну

```
«Strategy» інтерфейс      «Context»
SortStrategyInterface      ListSorter
  └─ sort(array): array      ├─ __construct(SortStrategyInterface)
                             ├─ setStrategy(SortStrategyInterface): void
Конкретні стратегії          └─ sort(array): array
BubbleSort
  └─ sort(array): array    Клієнт (Demo) вирішує яку стратегію передати
QuickSort
  └─ sort(array): array
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс Strategy

```php
// SortStrategyInterface.php:6
interface SortStrategyInterface {
    public function sort(array $data): array;
}
```

Один метод — весь контракт. Context і Strategy зв'язані лише через нього.
Жодних залежностей від конкретних класів з обох боків.

### Крок 2 — Конкретні стратегії

```php
// BubbleSort.php:6-18
class BubbleSort implements SortStrategyInterface {
    public function sort(array $data): array {
        $n = count($data);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($data[$j] > $data[$j + 1]) {
                    [$data[$j], $data[$j + 1]] = [$data[$j + 1], $data[$j]];
                }
            }
        }
        return $data;
    }
}
```

```php
// QuickSort.php:6-23
class QuickSort implements SortStrategyInterface {
    public function sort(array $data): array {
        if (count($data) <= 1) return $data;
        $pivot = $data[0];
        $left  = array_filter(array_slice($data, 1), fn($x) => $x <= $pivot);
        $right = array_filter(array_slice($data, 1), fn($x) => $x > $pivot);
        return array_merge($this->sort(array_values($left)), [$pivot], $this->sort(array_values($right)));
    }
}
```

Кожна стратегія — ізольована, тестується незалежно, не знає про ListSorter.

### Крок 3 — Context (ListSorter)

```php
// ListSorter.php:6-22
class ListSorter {
    private SortStrategyInterface $strategy;

    public function __construct(SortStrategyInterface $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(SortStrategyInterface $strategy): void {
        $this->strategy = $strategy;
    }

    public function sort(array $data): array {
        return $this->strategy->sort($data);  // делегує стратегії
    }
}
```

ListSorter не має жодного if/switch. Він лише зберігає поточну стратегію
і делегує їй. setStrategy() дозволяє змінити алгоритм у рантаймі.

### Крок 4 — Як все працює в Demo

```php
// Demo.php:12-22

$data = [5, 3, 8, 1, 9, 2, 7, 4, 6];

$sorter = new ListSorter(new BubbleSort());
$sorter->sort($data);   // → [1, 2, 3, 4, 5, 6, 7, 8, 9]  (BubbleSort)

$sorter->setStrategy(new QuickSort());
$sorter->sort($data);   // → [1, 2, 3, 4, 5, 6, 7, 8, 9]  (QuickSort)
```

Той самий ListSorter, та сама вхідна множина — різні алгоритми під капотом.
Клієнт вирішує що використовувати, Context про це не знає.

---

## Потік виконання

```
Клієнт (Demo)
    │
    │  new ListSorter(new BubbleSort())
    │  sorter->sort($data)
    ▼
ListSorter::sort($data)
    │
    └─▶ $this->strategy->sort($data)
            └─▶ BubbleSort::sort($data)   → [1,2,3,4,5,6,7,8,9]

Клієнт (Demo)
    │
    │  setStrategy(new QuickSort())
    │  sorter->sort($data)
    ▼
ListSorter::sort($data)
    │
    └─▶ $this->strategy->sort($data)
            └─▶ QuickSort::sort($data)    → [1,2,3,4,5,6,7,8,9]
```

---

## Плюси та мінуси

| + | - |
|---|---|
| Новий алгоритм — новий клас, Context не змінюється | Клієнт повинен знати про всі наявні стратегії |
| Алгоритми ізольовані — тестуються незалежно | Зайвий рівень абстракції для 1-2 алгоритмів |
| Заміна алгоритму в рантаймі через setStrategy() | Збільшення кількості класів у проекті |

Застосовувати коли: є кілька варіантів алгоритму, потрібна їх взаємозамінність,
або потрібно прибрати умовні розгалуження з класу-контексту.