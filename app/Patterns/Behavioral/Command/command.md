# Паттерн Command

## Загальна теорія GoF

Command (Команда) — поведінковий паттерн, який перетворює запити або операції на об'єкти. Це дозволяє передавати їх як аргументи, ставити в чергу, логувати та підтримувати скасування операцій. Паттерн відокремлює ініціатора запиту (Invoker) від об'єкта, який його виконує (Receiver), прибираючи пряму залежність між ними. Застосовується коли потрібен undo/redo, черга операцій, логування дій або параметризація об'єктів виконуваними операціями.

---

## Завдання

Написати програму, використовуючи паттерн Command

- Готуємо піцу
- За кастомним рецептом від користувача, що містить у різних поєднаннях:
  - Сир
  - Бекон
  - Ананаси
  - Гриби
  - Морепродукти

---

## UML діаграма

```mermaid
classDiagram
    class Command {
        <<interface>>
        +execute() void
        +undo() void
    }
    class PizzaInterface {
        <<interface>>
        +addIngredient(ingredient) void
        +removeIngredient(ingredient) void
        +getIngredients() array
    }
    class Pizza {
        -ingredients: array
        +addIngredient(ingredient) void
        +removeIngredient(ingredient) void
        +getIngredients() array
    }
    class PizzaMaker {
        -history: array
        +addCommand(command) void
        +undo() void
    }
    class AddCheeseCommand {
        -pizza: PizzaInterface
        +execute() void
        +undo() void
    }
    class AddBaconCommand {
        -pizza: PizzaInterface
        +execute() void
        +undo() void
    }
    class AddAnanasCommand {
        -pizza: PizzaInterface
        +execute() void
        +undo() void
    }
    class AddMushroomsCommand {
        -pizza: PizzaInterface
        +execute() void
        +undo() void
    }
    class AddSeafoodCommand {
        -pizza: PizzaInterface
        +execute() void
        +undo() void
    }
    class AddCustomIngredientCommand {
        -pizza: PizzaInterface
        -ingredient: string
        +execute() void
        +undo() void
    }
    PizzaInterface <|.. Pizza
    Command <|.. AddCheeseCommand
    Command <|.. AddBaconCommand
    Command <|.. AddAnanasCommand
    Command <|.. AddMushroomsCommand
    Command <|.. AddSeafoodCommand
    Command <|.. AddCustomIngredientCommand
    PizzaMaker --> Command
    AddCheeseCommand --> PizzaInterface
    AddBaconCommand --> PizzaInterface
    AddAnanasCommand --> PizzaInterface
    AddMushroomsCommand --> PizzaInterface
    AddSeafoodCommand --> PizzaInterface
    AddCustomIngredientCommand --> PizzaInterface
```

---

## Навіщо потрібен Command?

Проблема: ти хочеш виконувати дії над об'єктом (додати інгредієнт), але при цьому
вміти їх скасовувати, ставити в чергу, логувати — не захаращуючи сам об'єкт цією логікою.

Без Command undo-логіка жила б всередині Pizza або в Demo. Додаси п'ять видів дій —
п'ять if/switch на відкат в одному місці.

Рішення Command: кожна дія — окремий об'єкт з методами execute() і undo().
Invoker (PizzaMaker) зберігає історію і не знає, що саме робить команда.

---

## Учасники паттерну

```
«Command» інтерфейс          «Invoker»
Command                       PizzaMaker
  ├─ execute(): void            ├─ addCommand(Command)
  └─ undo(): void               └─ undo()

Конкретні команди             «Receiver»
AddCheeseCommand               Pizza
AddBaconCommand                  ├─ addIngredient(string)
AddAnanasCommand                 └─ removeIngredient(string)
AddMushroomsCommand
AddSeafoodCommand
AddCustomIngredientCommand    ← універсальна, приймає рядок
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс Command

`Command.php:7-8`
```php
interface Command {
    public function execute(): void;
    public function undo(): void;
}
```

Два методи — все, що потрібно. execute() виконує дію, undo() відкочує її.
Invoker працює тільки через цей інтерфейс, нічого не знаючи про конкретні команди.

---

### Крок 2 — Receiver (Pizza)

`Pizza.php:9-20`
```php
class Pizza {
    private array $ingredients = [];

    public function addIngredient(string $ingredient): void {
        $this->ingredients[] = $ingredient;
    }
    public function removeIngredient(string $ingredient): void {
        $key = array_search($ingredient, $this->ingredients);
        if ($key !== false) {
            array_splice($this->ingredients, $key, 1);
        }
    }
}
```

Receiver — об'єкт, над яким виконуються дії. Він не знає ні про команди,
ні про Invoker. Просто надає методи зміни стану.

---

### Крок 3 — Конкретні команди

Кожна жорстко-закодована команда інкапсулює один інгредієнт:

`AddCheeseCommand.php:5-19`
```php
readonly class AddCheeseCommand implements Command {
    public function __construct(private Pizza $pizza) {}

    public function execute(): void { $this->pizza->addIngredient('Сир'); }
    public function undo(): void    { $this->pizza->removeIngredient('Сир'); }
}
```

readonly — тому що після створення команда не змінюється: піца та інгредієнт зафіксовані.

Універсальна команда (додана для інтеграції з Interpreter):

`AddCustomIngredientCommand.php:5-20`
```php
readonly class AddCustomIngredientCommand implements Command {
    public function __construct(
        private Pizza  $pizza,
        private string $ingredient   // ← інгредієнт передається ззовні
    ) {}

    public function execute(): void { $this->pizza->addIngredient($this->ingredient); }
    public function undo(): void    { $this->pizza->removeIngredient($this->ingredient); }
}
```

Різниця: замість hardcoded рядка — параметр. Це дозволяє Interpreter створювати команди
на льоту з будь-якого рядка, не плодячи нові класи.

---

### Крок 4 — Invoker (PizzaMaker)

`PizzaMaker.php:5-23`
```php
class PizzaMaker {
    private array $history = [];

    public function addCommand(Command $command): void {
        $command->execute();          // одразу виконуємо
        $this->history[] = $command;  // зберігаємо для можливого undo
    }

    public function undo(): void {
        if (empty($this->history)) return;
        $command = array_pop($this->history);
        $command?->undo();
    }
}
```

Invoker — менеджер команд. Він:
— не знає що робить команда (працює через інтерфейс)
— зберігає історію виконаних команд (стек)
— при undo бере останню команду і відкочує її

---

### Крок 5 — Як все працює в Demo

`Demo.php:13-33`

```
$pizza = new Pizza();
$maker = new PizzaMaker();

$maker->addCommand(new AddCheeseCommand($pizza));    // execute → "Сир"
$maker->addCommand(new AddBaconCommand($pizza));     // execute → "Бекон"
$maker->addCommand(new AddAnanasCommand($pizza));    // execute → "Ананас"
│
│  pizza: [Сир, Бекон, Ананас]
│  history: [CheeseCmd, BaconCmd, AnanasCmd]
│
$maker->undo();   // pop AnanasCmd → undo → removeIngredient("Ананас")
│
│  pizza: [Сир, Бекон]
│  history: [CheeseCmd, BaconCmd]
│
$maker->addCommand(new AddMushroomsCommand($pizza)); // execute → "Гриби"
$maker->addCommand(new AddSeafoodCommand($pizza));   // execute → "Морепродукти"

Підсумок: [Сир, Бекон, Гриби, Морепродукти]
```

---

## Потік виконання

```
Клієнт (Demo)
    │
    │  new AddCheeseCommand($pizza)
    ▼
PizzaMaker::addCommand(command)
    │
    ├─▶ command->execute()
    │       └─▶ Pizza::addIngredient("Сир")
    │
    └─▶ history[] = command

PizzaMaker::undo()
    │
    └─▶ command->undo()
            └─▶ Pizza::removeIngredient("Сир")

PizzaMaker ніколи не викликає Pizza напряму. Тільки через команду.
```

---

## Плюси та мінуси

```
┌──────────────────────────────────────────────────────┬──────────────────────────────────────────────────────┐
│                          +                           │                          -                           │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Undo/Redo з коробки — команда знає як відкотити      │ Багато маленьких класів при великій кількості команд │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Invoker не залежить від конкретних дій               │ Для простих операцій виглядає як overkill            │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Легко додати чергу, логування, транзакції            │ Undo може бути складним якщо дія не оборотна         │
└──────────────────────────────────────────────────────┴──────────────────────────────────────────────────────┘
```

Застосовувати коли: потрібен undo/redo, черга операцій, логування дій, або потрібно
параметризувати об'єкт виконуваними операціями.