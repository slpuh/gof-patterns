# Паттерн Iterator

## Загальна теорія GoF

Iterator — поведінковий паттерн, який надає спосіб послідовного обходу елементів агрегованого об'єкта без розкриття його внутрішнього представлення. Паттерн відокремлює логіку обходу від самої колекції, дозволяючи мати кілька незалежних ітераторів одночасно. Застосовують коли потрібно підтримати кілька способів обходу однієї колекції або приховати від клієнта деталі зберігання даних.

---

## Завдання

Написати програму з використанням паттерну Iterator.

- Створити список книг (ім'я автора, назва, рік видання)
- Реалізувати три ітератори, які обходять список книг за трьома полями відповідно у порядку зростання

---

## UML діаграма

```mermaid
classDiagram
    class BookCollectionInterface {
        <<interface>>
        +addBooks(array): static
        +getIteratorByAuthor(): BookListIterator
        +getIteratorByTitle(): BookListIterator
        +getIteratorByYear(): BookListIterator
    }
    class BookList {
        -array books
        +addBooks(array): static
        +getIteratorByAuthor(): BookListIterator
        +getIteratorByTitle(): BookListIterator
        +getIteratorByYear(): BookListIterator
    }
    class BookListIterator {
        <<abstract>>
        #array sorted
        -int position
        -bool isSorted
        #getComparison(): callable
        -sort(): void
        +rewind(): void
        +current(): Book
        +key(): int
        +next(): void
        +valid(): bool
    }
    class AuthorIterator {
        #getComparison(): callable
    }
    class TitleIterator {
        #getComparison(): callable
    }
    class YearIterator {
        #getComparison(): callable
    }
    class Book {
        <<readonly>>
        +string author
        +string title
        +int year
    }
    class BookListFactory {
        +create(int, string): Book[]
    }

    BookList ..|> BookCollectionInterface
    BookListIterator ..|> Iterator
    AuthorIterator --|> BookListIterator
    TitleIterator --|> BookListIterator
    YearIterator --|> BookListIterator
    BookList --> BookListIterator
    BookListIterator --> Book
```

---

## Навіщо потрібен Iterator?

Проблема: є колекція книг (BookList), і потрібно обходити її в різних порядках —
за автором, назвою, роком. Якщо покласти логіку сортування в BookList — він розростається
і змішує зберігання з обходом. Клієнтський код прив'язується до внутрішньої структури.

Без Iterator: BookList має три методи sortByAuthor/sortByTitle/sortByYear, які
повертають масиви. Клієнт робить foreach по масиву — знає як дістати дані.
Змінюєш структуру — міняєш усіх клієнтів.

Розв'язок Iterator: обхід виноситься в окремий об'єкт-ітератор. BookList повертає
ітератор, клієнт обходить через foreach — нічого не знаючи про те, як дані
відсортовані й зберігаються всередині.

---

## Учасники паттерну

```
«Aggregate» інтерфейс             «Iterator» (PHP built-in)
BookCollectionInterface            BookListIterator (abstract)
  ├─ addBooks(array): static          ├─ current(): Book
  ├─ getIteratorByAuthor(): iterator  ├─ key(): int
  ├─ getIteratorByTitle(): iterator   ├─ next(): void
  └─ getIteratorByYear(): iterator    ├─ rewind(): void
                                      └─ valid(): bool

Конкретна колекція
BookList                           Конкретні ітератори
  └─ реалізує BookCollectionInterface AuthorIterator   (сортує за author)
                                      TitleIterator    (сортує за title)
«Value Object»                        YearIterator     (сортує за year)
Book (readonly)
  ├─ author: string               «Factory»
  ├─ title: string                BookListFactory
  └─ year: int                      └─ create(int, locale): Book[]
```

---

## Кроки реалізації

### Крок 1 — Value Object (Book)

```php
// Book.php:6-12
readonly class Book {
    public function __construct(
        public string $author,
        public string $title,
        public int    $year
    ) {}
}
```

readonly — після створення книга не змінюється. Всі поля публічні,
але незмінні — getters не потрібні, код читається як структура.

### Крок 2 — Abstract Iterator (BookListIterator)

```php
// BookListIterator.php:8-40
abstract class BookListIterator implements Iterator {
    protected array $sorted = [];
    private int  $position = 0;
    private bool $isSorted  = false;

    abstract protected function getComparison(): callable;

    private function sort(): void {
        if (!$this->isSorted) {
            usort($this->sorted, $this->getComparison());
            $this->isSorted = true;
        }
    }

    public function rewind(): void {
        $this->sort();    // ← сортування лише при першому rewind
        $this->position = 0;
    }
    // current(), key(), next(), valid() — стандартні
}
```

Ключовий момент: sort() викликається лише один раз — при першому rewind().
Lazy sorting: якщо foreach ніколи не запуститься, сортування не відбудеться.

### Крок 3 — Конкретні ітератори

Кожен конкретний ітератор реалізує лише getComparison():

```php
// AuthorIterator.php:6-9
class AuthorIterator extends BookListIterator {
    protected function getComparison(): callable {
        return fn(Book $a, Book $b) => $a->author <=> $b->author;
    }
}
```

TitleIterator — сортує за $b->title.
YearIterator  — сортує за $b->year.

Spaceship operator (<=>): повертає -1, 0, 1 — ідеально для usort().
Три класи по 5 рядків замість трьох методів сортування в одному класі.

### Крок 4 — Колекція (BookList)

```php
// BookList.php:6-24
class BookList implements BookCollectionInterface {
    private array $books = [];

    public function addBooks(array $books): static {
        foreach ($books as $book) { $this->books[] = $book; }
        return $this;
    }

    public function getIteratorByAuthor(): BookListIterator {
        return new AuthorIterator($this->books);
    }
    public function getIteratorByTitle(): BookListIterator {
        return new TitleIterator($this->books);
    }
    public function getIteratorByYear(): BookListIterator {
        return new YearIterator($this->books);
    }
}
```

BookList не знає як ітератори сортують — тільки створює їх.
addBooks() повертає static — fluent interface для ланцюжкового виклику.

### Крок 5 — Як все працює в Demo

```php
// Demo.php:19-25

$collection = (new BookList())->addBooks(BookListFactory::create(20));

foreach ($collection->getIteratorByAuthor() as $book) { ... }
// → rewind() → sort() за author → обхід відсортованого масиву

foreach ($collection->getIteratorByTitle() as $book) { ... }
// → rewind() → sort() за title → обхід відсортованого масиву

foreach ($collection->getIteratorByYear() as $book) { ... }
// → rewind() → sort() за year → обхід відсортованого масиву
```

Клієнт (Demo) не знає що всередині масив. Він лише ітерується.
BookListFactory генерує тестові книги через Faker (20 штук за замовчуванням).

---

## Потік виконання

```
Demo
    │
    │  getIteratorByAuthor()
    ▼
BookList → new AuthorIterator($books)   // копія масиву
    │
    │  foreach → rewind()
    ▼
BookListIterator::sort()
    │  usort($this->sorted, fn(a,b) => a->author <=> b->author)
    │  $isSorted = true
    │
    ├─▶ current() → Book("Бондаренко Іван", ...)
    ├─▶ next() → position++
    ├─▶ current() → Book("Грінченко Олесь", ...)
    └─▶ ...

Кожен ітератор отримує власну копію масиву при створенні — не
впливає на оригінальний порядок у BookList.
```

---

## Плюси та мінуси

| + | - |
|---|---|
| Клієнт не знає про внутрішню структуру колекції | Кожен ітератор зберігає копію масиву — пам'ять |
| Декілька ітераторів одночасно по одній колекції | Для простих колекцій може бути overkill |
| Новий порядок сортування — новий клас, 5 рядків | Lazy sort — несподіваний порядок виконання для новачків |
| Сумісність з foreach, array_map, array_filter нативно | Потрібно пам'ятати rewind() при повторному обході |

Застосовувати коли: потрібно надати кілька способів обходу колекції або
приховати внутрішнє представлення від клієнтського коду.