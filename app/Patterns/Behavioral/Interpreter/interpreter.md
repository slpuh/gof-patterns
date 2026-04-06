# Паттерн Interpreter

## Загальна теорія GoF

Interpreter (Інтерпретатор) — поведінковий паттерн, який визначає граматику деякої мови і надає інтерпретатор для обробки речень цієї мови. Кожне правило граматики представляється окремим класом з методом `interpret()`, а парсер будує з вхідного рядка дерево об'єктів-виразів (AST). Виклик `interpret()` на кореневому виразі рекурсивно обходить усе дерево. Застосовується для обробки конфігурацій, DSL, фільтрів, формул та інших міні-мов, правила яких змінюються або розширюються.

---

## Завдання

Написати програму, що розширює паттерн Command — додає обробку кастомного рецепту у вигляді рядка

---

## UML діаграма

```mermaid
classDiagram
    class Expression {
        <<interface>>
        +interpret(context) void
    }
    class RecipeParser {
        <<interface>>
        +parse(recipe) Expression
    }
    class RecipeContext {
        -sauceAdded: bool
        -addedIngredients: array
        +pizza: PizzaInterface
        +maker: PizzaMaker
        +hasSauce() bool
        +markSauceAdded() void
        +hasIngredient(name) bool
        +addIngredient(name) void
    }
    class RecipeExpression {
        -expressions: array
        +interpret(context) void
    }
    class SauceExpression {
        -ingredient: IngredientExpression
        +interpret(context) void
    }
    class ToppingsExpression {
        -ingredients: array
        +interpret(context) void
    }
    class IngredientExpression {
        -ingredient: string
        +interpret(context) void
    }
    class CommaSeparatedRecipeParser {
        +parse(recipe) Expression
    }
    Expression <|.. RecipeExpression
    Expression <|.. SauceExpression
    Expression <|.. ToppingsExpression
    Expression <|.. IngredientExpression
    RecipeParser <|.. CommaSeparatedRecipeParser
    RecipeExpression --> Expression
    SauceExpression --> IngredientExpression
    ToppingsExpression --> IngredientExpression
    CommaSeparatedRecipeParser --> RecipeExpression
    IngredientExpression --> RecipeContext
```

---

## Навіщо потрібен Interpreter?

Проблема: є рядок на «міні-мові» (рецепт піци, формула, команда), і потрібно
перетворити його на дії над об'єктами — не захламлюючи бізнес-логіку парсингом.

Без Interpreter ти б розбирав рядок прямо в Demo або в команді. Додаш новий синтаксис —
полізеш змінювати купу місць.

Рішення Interpreter: кожен елемент мови — окремий клас з методом `interpret()`. Парсер
збирає з рядка дерево об'єктів-виразів (AST), а потім кореневий вираз рекурсивно
інтерпретує все дерево. Контекст зберігає стан інтерпретації і дозволяє виразам
приймати рішення на основі того, що вже було оброблено.

---

## Учасники паттерну

### Ключові концепції: Terminal vs Non-terminal

В Interpreter є два типи виразів:

**Terminal (термінальні)** — листові вузли дерева. Не містять інших виразів.
Виконують конкретну дію. У нашому випадку — `IngredientExpression`: бере один
інгредієнт і через Command додає його в піцу.

**Non-terminal (нетермінальні)** — складені вузли. Містять всередині інші вирази
і визначають логіку їх комбінації. Можуть додавати свою валідацію перед делегуванням.
У нашому випадку:
- `RecipeExpression` — корінь дерева, містить всі дочірні вирази
- `SauceExpression` — обертає `IngredientExpression`, перевіряє що соус тільки один
- `ToppingsExpression` — групує топпінги, перевіряє ліміт за кількістю

Суть паттерну — саме дерево виразів, а не плаский список:

```
RecipeExpression                         ← non-terminal (корінь)
  ├── SauceExpression                    ← non-terminal (валідація + делегування)
  │     └── IngredientExpr("Томатний соус")  ← terminal (конкретна дія)
  └── ToppingsExpression                 ← non-terminal (ліміт + делегування)
        ├── IngredientExpr("Моцарела")       ← terminal
        ├── IngredientExpr("Салямі")         ← terminal
        ├── IngredientExpr("Бекон")          ← terminal
        ├── IngredientExpr("Гриби")          ← terminal
        └── IngredientExpr("Креветки")       ← terminal
```

### Схема учасників

```
«Expression» інтерфейс              «Context» (stateful)
Expression                          RecipeContext
  └─ interpret(context): void         ├─ pizza: PizzaInterface
                                      ├─ maker: PizzaMaker
Terminal вираз                        ├─ sauceAdded: bool
IngredientExpression                  ├─ addedIngredients: array
  └─ interpret() →                    ├─ hasSauce(): bool
     перевірка дубліката,             ├─ markSauceAdded(): void
     maker->addCommand(...)           ├─ hasIngredient(): bool
                                      └─ addIngredient(): void
Non-terminal вирази
RecipeExpression                    «Parser» інтерфейс
  └─ містить Expression[]           RecipeParser
     interpret() → foreach            └─ parse(string): Expression
                                            ↑ повертає один кореневий вираз,
SauceExpression                             а не масив!
  └─ містить IngredientExpression
     interpret() → перевіряє         Конкретний парсер
     що соус один, делегує           CommaSeparatedRecipeParser
                                       ├─ SAUCES: список допустимих соусів
ToppingsExpression                     ├─ TOPPINGS: список допустимих топпінгів
  └─ містить IngredientExpression[]    ├─ валідація: порожній рядок, невалідні
     interpret() → перевіряє ліміт,   │   символи, невідомі інгредієнти
     делегує кожному                  └─ будує дерево: SauceExpression + ToppingsExpression
                                           обгорнуті в RecipeExpression
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс Expression

`Expression.php`
```php
interface Expression {
    public function interpret(RecipeContext $context): void;
}
```

Кожне «слово» мови реалізує цей інтерфейс. `interpret()` — точка виконання.
Єдиний контракт для terminal і non-terminal виразів — клієнтський код не знає
з яким типом працює (поліморфізм).

---

### Крок 2 — Контекст (RecipeContext) — stateful

`RecipeContext.php`
```php
class RecipeContext {
    private bool $sauceAdded = false;
    private array $addedIngredients = [];

    public function __construct(
        public readonly PizzaInterface $pizza,
        public readonly PizzaMaker     $maker
    ) {}

    public function hasSauce(): bool          { return $this->sauceAdded; }
    public function markSauceAdded(): void    { $this->sauceAdded = true; }
    public function hasIngredient(string $name): bool {
        return in_array($name, $this->addedIngredients);
    }
    public function addIngredient(string $name): void {
        $this->addedIngredients[] = $name;
    }
}
```

Контекст — спільний стан, який передається всім виразам при інтерпретації.

Чому stateful (а не просто DTO):
- Зберігає які інгредієнти вже додано — дозволяє `IngredientExpression` перевіряти дублікати
- Зберігає прапор соусу — дозволяє `SauceExpression` перевіряти що соус тільки один
- Non-terminal вирази читають стан контексту і приймають рішення на його основі

Залежить від `PizzaInterface` (а не `Pizza`) — контекст не прив'язаний до конкретного класу.

---

### Крок 3 — Інтерфейс парсера

`RecipeParser.php`
```php
interface RecipeParser {
    public function parse(string $recipe): Expression;
}
```

Важливо: `parse()` повертає один `Expression` (кореневий), а не масив.
Дерево виразів інкапсульовано — клієнт викликає `interpret()` на корені,
а дерево само себе рекурсивно обходить.

Можна додати `SemicolonRecipeParser`, `JsonRecipeParser` — не змінюючи ні виразів,
ні контексту.

---

### Крок 4 — Конкретний парсер (CommaSeparatedRecipeParser)

`CommaSeparatedRecipeParser.php`
```php
readonly class CommaSeparatedRecipeParser implements RecipeParser {

    private const SAUCES   = ['томатний соус', 'вершковий соус', 'барбекю соус'];
    private const TOPPINGS = ['моцарела', 'салямі', 'бекон', 'гриби', ...];

    public function parse(string $recipe): Expression {
        // 1. Валідація порожнього рядка
        if (trim($recipe) === '') → InvalidArgumentException

        // 2. Розбивка по комі + trim + фільтр порожніх
        $parts = array_filter(array_map('trim', explode(',', $recipe)))

        // 3. Для кожного токена — один прохід:
        foreach ($parts as $part) {
            //  a) regex-валідація: тільки букви і пробіли
            //  b) перевірка що інгредієнт є в SAUCES або TOPPINGS
            //  c) створення IngredientExpression
            //  d) загортання в SauceExpression або додавання в toppings[]
        }

        // 4. Збирання дерева
        return new RecipeExpression([
            ...sauceExpressions,
            new ToppingsExpression($toppings)
        ]);
    }
}
```

Парсер відповідає за:
- Валідацію вхідного рядка (порожнеча, невалідні символи, невідомі інгредієнти)
- Класифікацію інгредієнтів (соус vs топпінг)
- Побудову дерева виразів (AST)

Парсер НЕ відповідає за:
- Бізнес-правила (ліміт топпінгів, один соус) — це роблять самі вирази
- Виконання дій — це робить `interpret()`

---

### Крок 5 — Terminal вираз (IngredientExpression)

`IngredientExpression.php`
```php
readonly class IngredientExpression implements Expression {
    public function __construct(private string $ingredient) {}

    public function interpret(RecipeContext $context): void {
        if ($context->hasIngredient($this->ingredient)) {
            throw new RuntimeException("Дублювання інгредієнту: ...");
        }

        $context->maker->addCommand(
            new AddCustomIngredientCommand($context->pizza, $this->ingredient)
        );
        $context->addIngredient($this->ingredient);
    }
}
```

Це термінальний вузол — листовий елемент дерева розбору. Один інгредієнт = один об'єкт.

Що робить `interpret()`:
1. Перевіряє через контекст, чи немає дубліката
2. Створює Command і додає його в `PizzaMaker` (зберігається історія undo)
3. Реєструє інгредієнт у контексті (щоб наступні вирази його бачили)

Замість того щоб напряму змінювати піцу, він делегує Command — тому працює undo.

---

### Крок 6 — Non-terminal: RecipeExpression (корінь дерева)

`RecipeExpression.php`
```php
readonly class RecipeExpression implements Expression {
    /** @param Expression[] $expressions */
    public function __construct(private array $expressions) {}

    public function interpret(RecipeContext $context): void {
        foreach ($this->expressions as $expression) {
            $expression->interpret($context);
        }
    }
}
```

Кореневий non-terminal. Сам нічого не додає в піцу — тільки делегує дочірнім
виразам. Це класичний Composite всередині Interpreter.

Клієнтський код викликає `interpret()` на корені — і все дерево рекурсивно обходиться.
Клієнт не знає про внутрішню структуру (соуси, топпінги, ліміти).

---

### Крок 7 — Non-terminal: SauceExpression (валідація соусу)

`SauceExpression.php`
```php
readonly class SauceExpression implements Expression {
    public function __construct(private IngredientExpression $ingredient) {}

    public function interpret(RecipeContext $context): void {
        $this->checkExistsSauce($context->hasSauce());

        $this->ingredient->interpret($context);
        $context->markSauceAdded();
    }

    private function checkExistsSauce(bool $hasSauce): void {
        if ($hasSauce) {
            throw new RuntimeException('Піца вже має соус');
        }
    }
}
```

Non-terminal, який обертає terminal (`IngredientExpression`) і додає
бізнес-правило: піца може мати тільки один соус.

Порядок дій в `interpret()`:
1. Перевіряє через контекст — є вже соус?
2. Якщо ні — делегує `IngredientExpression` (додавання інгредієнта)
3. Позначає в контексті що соус додано

Валідація живе у виразі, а не в парсері — вираз самодостатній і можна
використовувати без парсера.

---

### Крок 8 — Non-terminal: ToppingsExpression (група + ліміт)

`ToppingsExpression.php`
```php
readonly class ToppingsExpression implements Expression {
    private const MAX_TOPPINGS = 10;

    /** @param IngredientExpression[] $ingredients */
    public function __construct(private array $ingredients) {}

    public function interpret(RecipeContext $context): void {
        $this->checkMaxToppings();

        foreach ($this->ingredients as $ingredient) {
            $ingredient->interpret($context);
        }
    }

    private function checkMaxToppings(): void {
        if (count($this->ingredients) > self::MAX_TOPPINGS) {
            throw new RuntimeException("Максимальна кількість топпінгів: " . self::MAX_TOPPINGS);
        }
    }
}
```

Схожий на `RecipeExpression` (групує дочірні), але додає власне бізнес-правило:
ліміт на кількість топпінгів. Це і відрізняє non-terminal від простого циклу —
кожен рівень дерева може мати свою логіку.

---

### Крок 9 — Як все працює в Demo

`Demo.php`

```
$recipeString = "Томатний соус, Моцарела, Салямі, Бекон, Гриби, Креветки";

$pizza   = new Pizza();
$maker   = new PizzaMaker();
$context = new RecipeContext($pizza, $maker);   ← stateful контекст

$parser = new CommaSeparatedRecipeParser();
$recipe = $parser->parse($recipeString);        ← будує дерево (один кореневий Expression)
$recipe->interpret($context);                   ← один рядок — дерево само себе обходить

Що відбувається всередині interpret():

RecipeExpression.interpret(context)
  │
  ├── SauceExpression.interpret(context)
  │     ├── checkExistsSauce() → соусу ще немає, ОК
  │     ├── IngredientExpr("Томатний соус").interpret(context)
  │     │     ├── дублікат? ні
  │     │     ├── maker.addCommand(AddCustomIngredientCommand) → pizza.addIngredient()
  │     │     └── context.addIngredient("Томатний соус")
  │     └── context.markSauceAdded()
  │
  └── ToppingsExpression.interpret(context)
        ├── checkMaxToppings() → 5 топпінгів, ОК (ліміт 10)
        ├── IngredientExpr("Моцарела").interpret(context)
        │     ├── дублікат? ні
        │     ├── maker.addCommand(...) → pizza.addIngredient()
        │     └── context.addIngredient("Моцарела")
        ├── IngredientExpr("Салямі").interpret(context) → аналогічно
        ├── IngredientExpr("Бекон").interpret(context) → аналогічно
        ├── IngredientExpr("Гриби").interpret(context) → аналогічно
        └── IngredientExpr("Креветки").interpret(context) → аналогічно

$maker->undo()  →  скасовує останню команду → removeIngredient("Креветки")

Валідація в Demo:
  • Порожній рядок → InvalidArgumentException (парсер)
  • Цифри в інгредієнті → InvalidArgumentException (парсер)
  • Два соуси → RuntimeException (SauceExpression при interpret)
```

---

## Потік виконання

```
Рядок рецепту
    │
    ▼
CommaSeparatedRecipeParser        ← розбирає «мову» (валідація + класифікація)
    │
    ▼
RecipeExpression                  ← AST (дерево виразів)
  ├── SauceExpression               ├── non-terminal: валідація + делегування
  │     └── IngredientExpr          │     └── terminal: конкретна дія
  └── ToppingsExpression            └── non-terminal: ліміт + делегування
        ├── IngredientExpr                  └── terminal-и
        └── ...
    │  interpret(context)
    ▼
AddCustomIngredientCommand        ← Command: виконує + пам'ятає undo
    │  execute()
    ▼
PizzaInterface::addIngredient()   ← кінцева дія

Без Interpreter: парсинг рядка був би розмазаний по Demo або по команді.
Без Command: не було б undo після інтерпретації.
Без RecipeParser інтерфейсу: заміна формату рядка вимагала б змін у Demo.
Без non-terminal: не було б бізнес-правил (ліміт соусу, ліміт топпінгів).
Без stateful контексту: вирази не могли б перевіряти дублікати і стан.
```

---

## Розподіл відповідальності: парсер vs вирази

**Парсер (CommaSeparatedRecipeParser)** відповідає за:
- Синтаксис: формат рядка, розділювачі, допустимі символи
- Лексику: чи відомий інгредієнт (SAUCES / TOPPINGS)
- Структуру: побудову дерева (що в SauceExpression, що в ToppingsExpression)

**Вирази** відповідають за:
- Семантику: бізнес-правила при виконанні
- `SauceExpression` — «соус може бути тільки один»
- `ToppingsExpression` — «топпінгів не більше MAX_TOPPINGS»
- `IngredientExpression` — «дублікатів бути не може»

Чому так: парсер знає формат рядка, але не знає стан піци.
Вирази не знають формат рядка, але знають правила предметної галузі.

---

## Плюси та мінуси

```
┌──────────────────────────────────────────────────────┬──────────────────────────────────────────────────────┐
│                          +                           │                          -                           │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Граматика мови явно відображена в класах             │ При складній граматиці — вибух класів                │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Легко додати новий тип виразу (новий клас)           │ Продуктивність: для простих рядків — overkill        │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Легко додати новий парсер (новий формат рядка)       │ Відлагодження: потік стрибає між багатьма класами    │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Логіка парсингу і виконання чітко розділена          │ Потрібен хороший набір тестів для кожного виразу     │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Non-terminal дозволяють додавати бізнес-правила      │ Дерево ускладнює розуміння потоку даних              │
│ на кожному рівні дерева                              │                                                      │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Stateful контекст — вирази «бачать» що вже           │ Mutable state в контексті — треба стежити за         │
│ оброблено і приймають рішення                        │ порядком викликів                                    │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Кожен вираз самодостатній (можна                     │                                                      │
│ використовувати без парсера)                         │                                                      │
└──────────────────────────────────────────────────────┴──────────────────────────────────────────────────────┘
```

Застосовувати коли: потрібно обробляти рядки/запити на міні-мові, і правила цієї мови
будуть змінюватися або розширюватися (конфіги, DSL, фільтри, формули, рецепти).