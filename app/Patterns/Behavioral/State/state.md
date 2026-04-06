# Паттерн State

## Загальна теорія GoF

State — поведінковий паттерн, який дозволяє об'єкту змінювати свою поведінку залежно від внутрішнього стану так, що ззовні він виглядає як зміна класу. Паттерн виносить стан-специфічну логіку в окремі класи-стани, а об'єкт-контекст делегує роботу поточному стану. Застосовують коли об'єкт має кілька станів з різною поведінкою і необхідно уникнути розростання умовних конструкцій у методах.

---

## Завдання

Написати програму з використанням паттерну State.

- Піч для приготування піци
- Стани: Холодна, Готова до роботи, Перегрів
- Методи переходу між станами
- Метод bake(), який поводиться по-різному залежно від стану печі: у непрогрітому та перегрітому стані кидає виключення, у нормальному — працює

---

## UML діаграма

```mermaid
classDiagram
    class OvenStateInterface {
        <<interface>>
        +coolDown(Oven): void
        +heatUp(Oven): void
        +overheat(Oven): void
        +bake(Oven): string
    }
    class AbstractOvenState {
        <<abstract>>
        +coolDown(Oven): void
        +heatUp(Oven): void
        +overheat(Oven): void
    }
    class ColdOvenState {
        +heatUp(Oven): void
        +overheat(Oven): void
        +bake(Oven): string
    }
    class ReadyOvenState {
        +coolDown(Oven): void
        +overheat(Oven): void
        +bake(Oven): string
    }
    class OverheatedOvenState {
        +coolDown(Oven): void
        +heatUp(Oven): void
        +bake(Oven): string
    }
    class Oven {
        -OvenStateInterface state
        +__construct()
        +setState(OvenStateInterface): void
        +coolDown(): void
        +heatUp(): void
        +overheat(): void
        +bake(): string
    }
    class OvenStateFactory {
        -array instances$
        +get(string): OvenStateInterface$
    }
    class InvalidOvenStateException {
    }

    AbstractOvenState ..|> OvenStateInterface
    ColdOvenState --|> AbstractOvenState
    ReadyOvenState --|> AbstractOvenState
    OverheatedOvenState --|> AbstractOvenState
    Oven --> OvenStateInterface
    OvenStateFactory --> OvenStateInterface
```

---

## Навіщо потрібен State?

Проблема: піч (Oven) поводиться по-різному залежно від свого стану — холодна,
готова, перегріта. Без паттерну всі умови if/switch живуть в одному класі Oven.
Додаєш новий стан — правиш усі методи. Логіка розповзається по всьому класу.

Без State: Oven::bake() містить if ($state === 'cold') throw..., if ($state === 'ready')
return ..., if ($state === 'overheated') throw... — і так у кожному методі.

Розв'язок State: кожен стан — окремий клас з власною логікою переходів і поведінки.
Oven делегує виклик поточному стану. Стан сам вирішує як поводитись і в який
стан перейти далі.

---

## Учасники паттерну

```
«State» інтерфейс            «Context»
OvenStateInterface            Oven
  ├─ coolDown(Oven): void       ├─ __construct()     → початковий стан: ColdOvenState
  ├─ heatUp(Oven): void         ├─ setState(OvenStateInterface): void
  ├─ overheat(Oven): void       ├─ coolDown(): void
  └─ bake(Oven): string         ├─ heatUp(): void
                                ├─ overheat(): void
«Abstract State»               └─ bake(): string
AbstractOvenState
  └─ пусті реалізації           «Factory»
                                OvenStateFactory
Конкретні стани                   └─ get(string): OvenStateInterface (singleton)
ColdOvenState
ReadyOvenState
OverheatedOvenState
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс State

```php
// OvenStateInterface.php:5-10
interface OvenStateInterface {
    public function coolDown(Oven $oven): void;
    public function heatUp(Oven $oven): void;
    public function overheat(Oven $oven): void;
    public function bake(Oven $oven): string;
}
```

Кожен метод отримує $oven — щоб стан міг змінити контекст на новий стан
через $oven->setState(...). Стан сам керує переходами, не Oven.

### Крок 2 — Abstract State

```php
// AbstractOvenState.php
abstract class AbstractOvenState implements OvenStateInterface {
    public function coolDown(Oven $oven): void  {}
    public function heatUp(Oven $oven): void    {}
    public function overheat(Oven $oven): void  {}
}
```

Порожні реалізації за замовчуванням. Конкретний стан перевизначає лише ті методи,
які йому потрібні. Недозволені переходи або кидають виключення, або ігноруються.

### Крок 3 — Конкретні стани і переходи

```
ColdOvenState — піч холодна:
  heatUp()   → переходить до ReadyOvenState
  overheat() → InvalidOvenStateException (неможливо перегріти холодну)
  bake()     → InvalidOvenStateException (спочатку прогрійте)

ReadyOvenState — піч готова:
  coolDown() → переходить до ColdOvenState
  overheat() → переходить до OverheatedOvenState
  bake()     → повертає 'Піца готується.'   ← єдиний стан де bake() дозволений

OverheatedOvenState — перегрів:
  coolDown() → переходить до ColdOvenState
  heatUp()   → переходить до ReadyOvenState  ← "регулюємо температуру"
  bake()     → InvalidOvenStateException (повинна охолонути)
```

```php
// ReadyOvenState.php:5-16
class ReadyOvenState extends AbstractOvenState {
    public function coolDown(Oven $oven): void {
        $oven->setState(OvenStateFactory::get(ColdOvenState::class));
    }
    public function overheat(Oven $oven): void {
        $oven->setState(OvenStateFactory::get(OverheatedOvenState::class));
    }
    public function bake(Oven $oven): string {
        return 'Піца готується.';
    }
}
```

### Крок 4 — OvenStateFactory

```php
// OvenStateFactory.php
class OvenStateFactory {
    private static array $instances = [];

    public static function get(string $class): OvenStateInterface {
        if (!isset(self::$instances[$class])) {
            self::$instances[$class] = new $class();
        }
        return self::$instances[$class];
    }
}
```

Синглтон-пул: кожен клас стану існує в одному екземплярі. Переходи між станами
не створюють нових об'єктів — повертаються вже існуючі. Стани stateless,
тому shared instance безпечний.

### Крок 5 — Граф переходів

```
┌─────────────┐   heatUp()   ┌─────────────┐   overheat()  ┌──────────────────┐
│  ColdOven   │─────────────▶│  ReadyOven  │───────────────▶│ OverheatedOven   │
│             │              │             │                │                  │
│ bake() ✗   │              │ bake() ✓   │                │ bake() ✗        │
└─────────────┘              └─────────────┘                └──────────────────┘
      ▲                            │                               │
      │          coolDown()        │              coolDown()       │
      └────────────────────────────┘◀─────────────────────────────┘
                                   │
                                   │ heatUp() ──────────────────────▶ ReadyOven
```

### Крок 6 — Як все працює в Demo

```php
// Demo.php:13-43

$oven = new Oven();   // стан: ColdOvenState

$oven->bake();      // ColdOvenState::bake() → InvalidOvenStateException ✗
$oven->heatUp();    // ColdOvenState::heatUp() → setState(ReadyOvenState)
$oven->bake();      // ReadyOvenState::bake()  → "Піца готується." ✓
$oven->overheat();  // ReadyOvenState::overheat() → setState(OverheatedOvenState)
$oven->bake();      // OverheatedOvenState::bake() → InvalidOvenStateException ✗
$oven->heatUp();    // OverheatedOvenState::heatUp() → setState(ReadyOvenState)
$oven->bake();      // ReadyOvenState::bake() → "Піца готується." ✓

// Oven::bake() завжди виглядає як: return $this->state->bake($this);
// Уся логіка — в класах станів.
```

---

## Плюси та мінуси

| + | - |
|---|---|
| Стан-специфічна логіка зосереджена в одному класі | Багато класів при великій кількості станів |
| Новий стан — новий клас, Context не змінюється | Стани знають один про одного через переходи |
| Прибирає if/switch з Context повністю | Граф переходів розподілений по класах — важко читати |
| OvenStateFactory — без зайвих алокацій | Shared instances — стани мають бути stateless |

Застосовувати коли: об'єкт поводиться по-різному залежно від стану,
станів кілька, і логіка переходів між ними складна.