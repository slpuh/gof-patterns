
# Паттерн Observer

## Загальна теорія GoF

Observer — поведінковий паттерн, який визначає залежність типу «один до багатьох» між об'єктами. Коли стан одного об'єкта (Subject) змінюється, всі залежні об'єкти (Observer-и) автоматично отримують сповіщення і оновлюються. Паттерн застосовують коли кількість залежних об'єктів заздалегідь невідома або змінюється в рантаймі, а Subject не повинен знати конкретних типів своїх підписників.

---

## Завдання

Написати програму з використанням паттерну Observer.

- Сервіс попередження про шторми
- Може сповіщати підписників про наближення шторму
- Різні підписники — школи, аеропорт, дорожні служби — реагують на різний рівень попередження

---

## UML діаграма

```mermaid
classDiagram
    class AlertSubject {
        -SplObjectStorage observers
        -AlertLevel alertLevel
        +attach(SplObserver): void
        +detach(SplObserver): void
        +notify(): void
        +setAlertLevel(AlertLevel): void
        +getAlertLevel(): AlertLevel
    }
    class AlertLevel {
        <<enumeration>>
        Yellow
        Orange
        Red
        +label(): string
    }
    class SchoolAlertObserver {
        -array log
        +update(SplSubject): void
        +getLog(): array
    }
    class AirportAlertObserver {
        -array log
        +update(SplSubject): void
        +getLog(): array
    }
    class RoadServiceAlertObserver {
        -array log
        +update(SplSubject): void
        +getLog(): array
    }

    AlertSubject ..|> SplSubject
    SchoolAlertObserver ..|> SplObserver
    AirportAlertObserver ..|> SplObserver
    RoadServiceAlertObserver ..|> SplObserver
    AlertSubject --> AlertLevel
    AlertSubject --> SchoolAlertObserver
    AlertSubject --> AirportAlertObserver
    AlertSubject --> RoadServiceAlertObserver
```

---

## Навіщо потрібен Observer?

Проблема: є сервіс рівнів тривоги — він змінює стан, і кілька незалежних служб
(школа, аеропорт, дорожня служба) мають реагувати на зміни. Якщо сповіщати
кожну службу напряму — AlertSubject знатиме про всі конкретні класи.
Додаєш нову службу — змінюєш AlertSubject.

Без Observer: AlertSubject містить умови if/switch для кожної служби, знає
їх конкретні типи, розростається з кожним новим спостерігачем.

Розв'язок Observer: спостерігачі реєструються самі. AlertSubject знає лише
інтерфейс SplObserver. Виникає нова тривога — notify() обходить усіх зареєстрованих
і кожен вирішує сам, як реагувати.

---

## Учасники паттерну

```
«Subject» (SplSubject)           «Observer» (SplObserver)
AlertSubject                     SchoolAlertObserver
  ├─ attach(SplObserver): void     ├─ update(SplSubject): void
  ├─ detach(SplObserver): void     └─ getLog(): array
  ├─ notify(): void
  └─ setAlertLevel(AlertLevel)   AirportAlertObserver
                                   ├─ update(SplSubject): void
«Enum»                             └─ getLog(): array
AlertLevel
  ├─ Yellow                      RoadServiceAlertObserver
  ├─ Orange                        ├─ update(SplSubject): void
  └─ Red                           └─ getLog(): array
```

---

## Кроки реалізації

### Крок 1 — Subject (AlertSubject)

```php
// AlertSubject.php:8-40
class AlertSubject implements \SplSubject {
    private \SplObjectStorage $observers;
    private AlertLevel $alertLevel;

    public function attach(SplObserver $observer): void {
        $this->observers->attach($observer);
    }
    public function detach(SplObserver $observer): void {
        $this->observers->detach($observer);
    }
    public function notify(): void {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }
    public function setAlertLevel(AlertLevel $level): void {
        $this->alertLevel = $level;
        $this->notify();   // ← автоматично сповіщає всіх
    }
}
```

SplObjectStorage — хеш-множина об'єктів: attach/detach O(1), без дублікатів.
setAlertLevel() — єдина точка входу, яка змінює стан і одразу сповіщає.

### Крок 2 — Enum AlertLevel

```php
// AlertLevel.php:5-17
enum AlertLevel: string {
    case Yellow = 'Yellow';  // Можливий шторм
    case Orange = 'Orange';  // Сильний шторм
    case Red    = 'Red';     // Надзвичайна ситуація
}
```

Перелічуваний тип замість рядкових констант: компілятор відловлює помилки,
label() повертає людиночитаний опис прямо з enum.

### Крок 3 — Конкретні Observer

Кожен спостерігач реагує лише на «свій» рівень тривоги:

```php
// SchoolAlertObserver.php:11-16
public function update(SplSubject $subject): void {
    $level = $subject->getAlertLevel();
    if ($level === AlertLevel::Yellow) {
        $this->log[] = "[Школа] Рівень '{$level->label()}': учнів відправлено додому.";
    }
}
```

AirportAlertObserver — реагує лише на Orange.
RoadServiceAlertObserver — реагує лише на Red.

Ключовий момент: AlertSubject нічого не знає про ці умови. Логіка «хто що робить»
розподілена по класах-спостерігачах, а не зосереджена в одному місці.

### Крок 4 — Як все працює в Demo

```php
// Demo.php:13-45

$service = new AlertSubject();
$service->attach($school);
$service->attach($airport);
$service->attach($roadService);
│
$service->setAlertLevel(AlertLevel::Yellow);
│  notify() → school->update()     → "[Школа] ... учнів відправлено додому."
│           → airport->update()    → (Orange не збігся — мовчить)
│           → roadService->update()→ (Red не збігся — мовчить)
│
$service->setAlertLevel(AlertLevel::Orange);
│  notify() → school->update()     → (Yellow не збігся — мовчить)
│           → airport->update()    → "[Аеропорт] ... рейси скасовано."
│           → roadService->update()→ (Red не збігся — мовчить)
│
$service->setAlertLevel(AlertLevel::Red);
│  notify() → school->update()     → (Yellow не збігся — мовчить)
│           → airport->update()    → (Orange не збігся — мовчить)
│           → roadService->update()→ "[Дорожня служба] ... перекрито дороги."
```

---

## Потік виконання

```
Клієнт (Demo)
    │
    │  setAlertLevel(AlertLevel::Red)
    ▼
AlertSubject
    │  $this->alertLevel = Red
    │  notify()
    │
    ├─▶ SchoolAlertObserver::update($this)   → рівень Yellow? ні → мовчить
    ├─▶ AirportAlertObserver::update($this)  → рівень Orange? ні → мовчить
    └─▶ RoadServiceAlertObserver::update()   → рівень Red? так → логує дію

AlertSubject ніколи не викликає конкретні методи службових класів напряму.
```

---

## Плюси та мінуси

| + | - |
|---|---|
| Subject не залежить від конкретних спостерігачів | Порядок сповіщення не гарантовано |
| Новий спостерігач — новий клас, Subject не змінюється | Спостерігачі не знають один про одного |
| Реєстрація/відписка в рантаймі | Ланцюг оновлень може бути непередбачуваним |
| SPL-інтерфейси — стандартний PHP, не винаходимо велосипед | Memory leak якщо забути відписатись |

Застосовувати коли: зміна стану одного об'єкта має автоматично оновлювати
залежні об'єкти, кількість яких заздалегідь невідома.