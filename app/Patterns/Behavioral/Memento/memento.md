# Паттерн Memento

## Загальна теорія GoF

Memento (Знімок) — поведінковий паттерн, який дозволяє зберігати та відновлювати попередні стани об'єкта, не розкриваючи деталей його реалізації. Паттерн вводить три ролі: Originator (об'єкт, чий стан зберігається), Memento (незмінний знімок стану) та Caretaker (сховище знімків). Завдяки такому розподілу зовнішній код може управляти історією станів, не порушуючи інкапсуляцію Originator. Застосовується для реалізації undo/redo, версіонування документів, збереження контрольних точок.

---

## Завдання

Написати програму, використовуючи паттерн Memento

- Текстовий редактор
- Є функції:
  - Зберігати нову версію документа
  - Повертати певну версію документа

---

## UML діаграма

```mermaid
classDiagram
    class MementoInterface {
        <<interface>>
        +getVersion() int
        +getDocument() string
    }
    class OriginatorInterface {
        <<interface>>
        +save() MementoInterface
        +restore(memento) void
    }
    class EditorMemento {
        -document: string
        -version: int
        +getDocument() string
        +getVersion() int
    }
    class DocumentEditor {
        -document: string
        -version: int
        +setContent(content) void
        +getContent() string
        +getVersion() int
        +save() MementoInterface
        +restore(memento) void
    }
    class EditorHistory {
        -history: array
        +push(memento) void
        +get(version) MementoInterface
    }
    MementoInterface <|.. EditorMemento
    OriginatorInterface <|.. DocumentEditor
    DocumentEditor --> EditorMemento
    EditorHistory --> MementoInterface
```

---

## Навіщо потрібен Memento?

Проблема: текстовий редактор змінює документ, і потрібно вміти повернутися до конкретної
збереженої версії. Якщо зберігати історію прямо всередині DocumentEditor — він розростається,
знає про свої минулі стани, і логіка версіонування змішується з логікою редактора.

Без Memento: DocumentEditor зберігає масив рядків-версій, сам управляє історією,
сам вирішує що і коли зберігати. Ззовні не можна отримати стан без порушення інкапсуляції.

Рішення Memento: стан виноситься в окремий об'єкт-знімок (Memento).
Originator створює знімки і відновлюється з них. Caretaker зберігає історію знімків,
не знаючи що всередині. Кожен учасник знає тільки своє.

---

## Учасники паттерну

```
«Originator» інтерфейс        «Memento» інтерфейс
OriginatorInterface            MementoInterface
  ├─ save(): MementoInterface    ├─ getVersion(): int
  └─ restore(MementoInterface)   └─ getDocument(): string

Конкретний Originator          Конкретний Memento
DocumentEditor                 EditorMemento
  ├─ setContent(string)          ├─ getDocument(): string
  ├─ getContent(): string        └─ getVersion(): int
  ├─ getVersion(): int
  ├─ save(): MementoInterface    «Caretaker»
  └─ restore(MementoInterface)   EditorHistory
                                   ├─ push(MementoInterface)
                                   └─ get(int): ?MementoInterface
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс Memento

`MementoInterface.php:6-9`
```php
interface MementoInterface {
    public function getVersion(): int;
    public function getDocument(): string;
}
```

Інтерфейс містить все необхідне для відновлення стану.
`getVersion()` використовується Caretaker для індексації.
`getDocument()` потрібен Originator при виклику `restore()` — через інтерфейс, без приведення типів.

---

### Крок 2 — Інтерфейс Originator

`OriginatorInterface.php:6-9`
```php
interface OriginatorInterface {
    public function save(): MementoInterface;
    public function restore(MementoInterface $memento): void;
}
```

Обидва методи — частина загального контракту. `restore()` приймає `MementoInterface`,
що дозволяє Caretaker передавати знімок не знаючи його конкретного типу.

---

### Крок 3 — Memento (EditorMemento)

`EditorMemento.php:5-25`
```php
class EditorMemento implements MementoInterface {
    private string $document;
    private int $version;

    public function __construct(string $document, int $version) {
        $this->document = $document;
        $this->version  = $version;
    }

    public function getDocument(): string { return $this->document; }
    public function getVersion(): int     { return $this->version; }
}
```

Незмінний об'єкт — тільки конструктор і гетери, ніяких сетерів.
Після створення знімок не змінюється. Це гарантує що минулий стан не можна
випадково зіпсувати.

---

### Крок 4 — Originator (DocumentEditor)

`DocumentEditor.php:5-36`
```php
class DocumentEditor implements OriginatorInterface {
    private string $document = '';
    private int $version = 0;

    public function save(): MementoInterface {
        $this->version++;
        return new EditorMemento($this->document, $this->version);
    }

    public function restore(MementoInterface $memento): void {
        $this->document = $memento->getDocument();
        $this->version  = $memento->getVersion();
    }
}
```

`save()` інкрементує версію і фіксує поточний стан у новому знімку.
`restore()` приймає `MementoInterface` — Originator працює через контракт,
не прив'язуючись до конкретного класу знімка.

---

### Крок 5 — Caretaker (EditorHistory)

`EditorHistory.php:5-18`
```php
class EditorHistory {
    private array $history = [];   // int version => MementoInterface

    public function push(MementoInterface $memento): void {
        $this->history[$memento->getVersion()] = $memento;
    }

    public function get(int $version): ?MementoInterface {
        return $this->history[$version] ?? null;
    }
}
```

Caretaker зберігає знімки, індексуючи за версією. Він працює тільки через `MementoInterface`
і не знає що всередині знімка — ні тексту, ні інших деталей. `get()` повертає `null`
якщо версія не існує — безпечно, без виключень.

---

### Крок 6 — Як все працює в Demo

`Demo.php:13-34`

```
$editor  = new DocumentEditor();
$history = new EditorHistory();

saveVersion($editor, $history, 'Перший варіант документа.');
│  editor:  document="Перший варіант документа.", version=1
│  history: [1 => EditorMemento("Перший варіант документа.", 1)]
│
saveVersion($editor, $history, 'Другий варіант документа.');
│  editor:  document="Другий варіант документа.", version=2
│  history: [1 => ..., 2 => EditorMemento("Другий варіант документа.", 2)]
│
saveVersion($editor, $history, 'Третій варіант документа.');
│  editor:  document="Третій варіант документа.", version=3
│  history: [1 => ..., 2 => ..., 3 => EditorMemento("Третій варіант документа.", 3)]
│
$editor->restore($history->get(1));
│  editor:  document="Перший варіант документа.", version=1
│
Поточна v1: Перший варіант документа.
```

Повторюваний блок `setContent → push(save()) → output` винесено в `saveVersion()` —
один рядок виклику замість трьох.

---

## Потік виконання

```
Demo (клієнт)
    │
    │  setContent("...") + save()
    ▼
DocumentEditor                    EditorMemento
    │  version++                       │
    │  new EditorMemento(doc, ver) ───▶│ зберігає doc + ver
    │                                  │ (immutable)
    ▼
EditorHistory::push(memento)
    │  history[version] = memento
    │
    │  ...пізніше...
    │
EditorHistory::get(1)
    │  return history[1]
    ▼
DocumentEditor::restore(memento)
    │  document = memento->getDocument()
    │  version  = memento->getVersion()
    ▼
Стан відновлено

DocumentEditor ніколи не звертається до EditorHistory напряму.
EditorHistory ніколи не читає вміст знімка.
```

---

## Плюси та мінуси

```
┌──────────────────────────────────────────────────────┬──────────────────────────────────────────────────────┐
│                          +                           │                          -                           │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Інкапсуляція не порушена — стан прихований в Memento │ Пам'ять зростає з кожним знімком                     │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Originator не знає про історію — вона у зовнішньому  │ Для великих об'єктів знімок дорого копіювати         │
│ класі                                                │                                                      │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Caretaker простий — зберігає і віддає, нічого не знає│ Caretaker повинен стежити за часом життя знімків     │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Легкий undo/redo і версіонування без if/switch        │ В PHP немає пакетної видимості — не можна            │
│                                                      │ приховати Memento                                    │
└──────────────────────────────────────────────────────┴──────────────────────────────────────────────────────┘
```

Застосовувати коли: потрібен undo/redo, історія версій, відкат транзакцій, або збереження
контрольних точок (ігри, редактори, візарди з кроками назад).