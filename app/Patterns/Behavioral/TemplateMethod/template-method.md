# Паттерн Template Method

## Загальна теорія GoF

Template Method — поведінковий паттерн, який визначає скелет алгоритму в базовому класі, делегуючи реалізацію окремих кроків підкласам. Базовий клас фіксує загальну структуру алгоритму і не дозволяє підкласам її змінювати, але дозволяє перевизначати конкретні кроки. Застосовують коли є кілька класів з однаковим алгоритмом, що відрізняються лише в деяких деталях реалізації.

---

## Завдання

Написати програму з використанням паттерну Template Method.

- Програма для запису інформації у файл
- Записати поточну дату
- Записати поточний час

---

## UML діаграма

```mermaid
classDiagram
    class FileWriter {
        <<abstract>>
        -FILE_PATH: string
        +write(): string
        #getData(): string*
    }
    class DateFileWriter {
        #getData(): string
    }
    class TimeFileWriter {
        #getData(): string
    }

    DateFileWriter --|> FileWriter
    TimeFileWriter --|> FileWriter
```

---

## Навіщо потрібен Template Method?

Проблема: є кілька варіантів запису в файл — запис дати, запис часу, може бути
ще JSON, CSV тощо. Кожен варіант виконує однакові кроки: взяти дані → записати
у файл → повернути рядок результату. Відрізняється лише один крок — що саме писати.

Без Template Method: логіка запису (file_put_contents, формат результату) дублюється
в кожному класі. Змінюєш шлях до файлу — правиш усі класи.

Розв'язок Template Method: алгоритм (template) фіксується в базовому класі
як final-метод. Варіативна частина — абстрактний protected-метод getData().
Підкласи реалізують лише те, що змінюється.

---

## Учасники паттерну

```
«Abstract Class»              «Concrete Classes»
FileWriter                    DateFileWriter
  ├─ write(): string  (final)   └─ getData(): string  → date('Y-m-d')
  └─ getData(): string (abstract)
                                TimeFileWriter
                                  └─ getData(): string  → date('H:i:s')
```

---

## Кроки реалізації

### Крок 1 — Abstract Class (FileWriter)

```php
// FileWriter.php:6-16
abstract class FileWriter {
    private const FILE_PATH = __DIR__ . '/../../../../logs/data.log';

    final public function write(): string {
        $data = $this->getData();                              // ← hook
        file_put_contents(self::FILE_PATH, $data . PHP_EOL, FILE_APPEND);
        return "Записано в data.log: " . $data;
    }

    abstract protected function getData(): string;
}
```

write() — final: підкласи не можуть змінити алгоритм, лише дані для нього.
FILE_PATH — private const: підкласи не знають куди пишеться файл і не можуть
це змінити. Вся логіка запису — в одному місці.

### Крок 2 — Конкретні реалізації

```php
// DateFileWriter.php:6-9
class DateFileWriter extends FileWriter {
    protected function getData(): string {
        return date('Y-m-d');   // → "2024-11-15"
    }
}
```

```php
// TimeFileWriter.php:6-9
class TimeFileWriter extends FileWriter {
    protected function getData(): string {
        return date('H:i:s');   // → "14:32:07"
    }
}
```

Кожен підклас — лише один метод. Усе інше успадковується.
Новий варіант (наприклад JsonFileWriter) — ще один клас з одним методом.

### Крок 3 — Як все працює в Demo

```php
// Demo.php:12-20

$dateWriter = new DateFileWriter();
$dateWriter->write();
│  getData() → "2024-11-15"
│  file_put_contents(..., "2024-11-15\n", FILE_APPEND)
│  → "Записано в data.log: 2024-11-15"

$timeWriter = new TimeFileWriter();
$timeWriter->write();
│  getData() → "14:32:07"
│  file_put_contents(..., "14:32:07\n", FILE_APPEND)
│  → "Записано в data.log: 14:32:07"
```

Клієнт викликає write() — один і той самий метод для обох.
Поліморфізм через успадкування, а не через інтерфейс.

---

## Потік виконання

```
Клієнт (Demo)
    │
    │  $dateWriter->write()
    ▼
FileWriter::write()                    ← незмінний алгоритм (final)
    │
    ├─▶ $this->getData()               ← точка варіативності
    │       └─▶ DateFileWriter::getData() → "2024-11-15"
    │
    ├─▶ file_put_contents(FILE_PATH, "2024-11-15\n", FILE_APPEND)
    │
    └─▶ return "Записано в data.log: 2024-11-15"

FileWriter ніколи не залежить від конкретного підкласу.
Підкласи ніколи не дублюють логіку запису.
```

---

## Template Method vs Strategy

Обидва паттерни вирішують схожу задачу (варіативна частина алгоритму),
але різними механізмами:

| Template Method | Strategy |
|---|---|
| Успадкування | Композиція |
| Варіативна частина — метод | Варіативна частина — об'єкт |
| Підклас вибирається на старті | Стратегія змінюється в рантаймі |
| Менше класів | Більша гнучкість |

Template Method обирають коли алгоритм стабільний і підклас вибирається
один раз при створенні.

---

## Плюси та мінуси

| + | - |
|---|---|
| Дублювання прибрано — алгоритм в одному місці | Нова поведінка — новий підклас (успадкування жорстке) |
| final write() — підклас не може зламати алгоритм | Глибока ієрархія може стати важкочитаною |
| Легко додати новий варіант — один метод у підкласі | Поведінку не можна змінити в рантаймі |

Застосовувати коли: кілька класів мають однаковий алгоритм з відмінностями
в окремих кроках, і ці кроки відомі на етапі проектування.