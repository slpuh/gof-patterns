# Паттерн Adapter

## Загальна теорія GoF

Adapter (Адаптер) — структурний патерн, який дозволяє об'єктам з несумісними інтерфейсами працювати разом. Патерн виступає «перехідником» між двома класами: загортає об'єкт з одним інтерфейсом і надає інший інтерфейс, якого очікує клієнт. GoF виділяє два варіанти: Object Adapter (через композицію) і Class Adapter (через множинне наслідування). Патерн вирішує проблему сумісності вже існуючих класів без зміни їхнього вихідного коду.

---

## Завдання

Створіть адаптер для класу, що має інтерфейс нeanглійською мовою — достатньо одного-двох методів.

---

## UML діаграма

```mermaid
classDiagram
    class PrinterInterface {
        <<interface>>
        +print(title, content) string
    }

    class Printer {
        +print(title, content) string
    }

    class AdapteePrinter {
        +друкувати(заголовок, зміст) string
    }

    class AdapterPrinter {
        -adaptee: AdapteePrinter
        +__construct(adaptee: AdapteePrinter)
        +print(title, content) string
    }

    class Demo {
        +run()
    }

    PrinterInterface <|.. Printer
    PrinterInterface <|.. AdapterPrinter
    AdapterPrinter --> AdapteePrinter
    Demo ..> PrinterInterface
```

---

## Навіщо потрібен Adapter?

Проблема: є готовий клас `AdapteePrinter` з методом `друкувати()` українською. Ваш код очікує об'єкт з інтерфейсом `PrinterInterface`, де метод називається `print()`. Змінити `AdapteePrinter` не можна — це чужий або legacy-код.

Без Adapter довелося б або переписувати `AdapteePrinter`, або додавати умови в клієнтський код. Обидва варіанти погані.

Рішення Adapter: створюється клас-перехідник, який реалізує потрібний інтерфейс і всередині делегує виклик несумісному об'єкту.

---

## Учасники паттерну

```
«Target» інтерфейс      «Adaptee» — несумісний
PrinterInterface        AdapteePrinter
  └─ print(title, content)  └─ друкувати(заголовок, зміст)

«Adapter»               «Client»
AdapterPrinter          Demo
  ├─ implements PrinterInterface
  ├─ тримає $adaptee
  └─ print() → adaptee->друкувати()

Сумісний клас (для порівняння)
Printer implements PrinterInterface
```

---

## Кроки реалізації

### Крок 1 — Target інтерфейс

`PrinterInterface.php:5-8`
```php
interface PrinterInterface
{
    public function print(string $title, string $content): string;
}
```

Це контракт, якого очікує клієнтський код. Адаптуємо все під нього.

---

### Крок 2 — Несумісний клас (Adaptee)

`AdapteePrinter.php:5-10`
```php
class AdapteePrinter
{
    public function друкувати(string $заголовок, string $зміст): string
    {
        return "<h1>{$заголовок}</h1>\n<p>{$зміст}</p>";
    }
}
```

Корисний клас з HTML-форматуванням, але ім'я методу не збігається з інтерфейсом. Змінити не можна — це зовнішня або застаріла залежність.

---

### Крок 3 — Адаптер

`AdapterPrinter.php:5-17`
```php
class AdapterPrinter implements PrinterInterface
{
    private AdapteePrinter $adaptee;

    public function __construct(AdapteePrinter $adaptee)
    {
        $this->adaptee = $adaptee;
    }

    public function print(string $title, string $content): string
    {
        return $this->adaptee->друкувати($title, $content);  // трансляція виклику
    }
}
```

Адаптер реалізує потрібний інтерфейс і всередині перекладає виклик до Adaptee. Клієнт не знає, з чим працює — з `Printer` чи `AdapterPrinter`.

---

### Крок 4 — Використання

`Demo.php:16-22`
```php
$printer = new Printer();
$printer->print($title, $content);   // нативна реалізація

$adapter = new AdapterPrinter(new AdapteePrinter());
$adapter->print($title, $content);   // через адаптер — той самий інтерфейс!
```

Обидва об'єкти використовуються однаково. Клієнт не розрізняє їх.

---

## Як все працює / Потік виконання

```
Demo::run()
  ├─▶ new Printer()
  │     └─▶ print($title, $content) → повертає рядок напряму
  │
  └─▶ new AdapterPrinter(new AdapteePrinter())
        └─▶ print($title, $content)
              └─▶ $this->adaptee->друкувати($title, $content)
                    └─▶ повертає "<h1>...</h1>\n<p>...</p>"
```

---

## Object Adapter vs Class Adapter

Ця реалізація — **Object Adapter**: адаптер зберігає посилання на `$adaptee` (композиція). Альтернатива — **Class Adapter**: адаптер наслідує і Adaptee, і Target (множинне наслідування). У PHP Class Adapter реалізується через `extends` + `implements`.

Object Adapter гнучкіший: можна адаптувати і підкласи Adaptee. Class Adapter простіший, але прив'язує до конкретного класу Adaptee.

---

## Плюси та мінуси

| + | - |
|---|---|
| Дозволяє використовувати несумісні класи без змін | Додатковий клас-обгортка ускладнює структуру |
| Принцип єдиної відповідальності: трансляція окремо | При глибокій несумісності адаптер розростається |
| Відкритий/закритий: нові адаптери без зміни клієнта | Іноді простіше переписати Adaptee, ніж адаптувати |

Застосовувати коли: потрібно використати існуючий клас, але його інтерфейс не сумісний з рештою коду.