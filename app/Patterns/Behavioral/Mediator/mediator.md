# Паттерн Mediator

## Загальна теорія GoF

Mediator (Посередник) — поведінковий паттерн, який визначає об'єкт-посередник для інкапсуляції взаємодії між групою об'єктів-колег. Колеги більше не посилаються один на одного напряму — всі повідомлення проходять через посередника. Це скорочує кількість зв'язків між об'єктами з n×m до n+m і спрощує повторне використання компонентів. Застосовується в UI-компонентах, чат-системах, диспетчерах та сервісах готелю.

---

## Завдання

Написати програму, використовуючи паттерн Mediator

- Консьєрж-сервіс
- Можна давати завдання на:
  - Виклик таксі
  - Виклик майстра додому
  - Доставку квітів
- Нотифікувати відправника, не зв'язуючи їх напряму

---

## UML діаграма

```mermaid
classDiagram
    class ConciergeInterface {
        <<interface>>
        +request(client, service, details) void
        +notify(client, message) void
    }
    class ClientInterface {
        <<interface>>
        +getName() string
        +receive(message) void
        +getMessages() array
    }
    class ServiceInterface {
        <<interface>>
        +execute(details) string
    }
    class ServiceName {
        <<enumeration>>
        Flowers
        Taxi
        Handyman
    }
    class ConciergeMediator {
        -services: array
        +addService(name, service) self
        +request(client, service, details) void
        +notify(client, message) void
    }
    class Client {
        -name: string
        -messages: array
        +getName() string
        +receive(message) void
        +getMessages() array
        +requestService(service, concierge, details) void
    }
    class FlowerService {
        +execute(details) string
    }
    class TaxiService {
        +execute(details) string
    }
    class HandymanService {
        +execute(details) string
    }
    ConciergeInterface <|.. ConciergeMediator
    ClientInterface <|.. Client
    ServiceInterface <|.. FlowerService
    ServiceInterface <|.. TaxiService
    ServiceInterface <|.. HandymanService
    ConciergeMediator --> ClientInterface
    ConciergeMediator --> ServiceInterface
    ConciergeMediator --> ServiceName
    Client --> ConciergeInterface
```

---

## Навіщо потрібен Mediator?

Проблема: клієнт хоче викликати таксі, доставити квіти або викликати майстра. Якщо він звертається
до кожного сервісу напряму — він знає про всіх них, сервіси знають про клієнта, зв'язків стає
n×m. Додаси новий сервіс — доведеться змінювати клієнт.

Без Mediator: Client → TaxiService, Client → FlowerService, Client → HandymanService.
Кожен сервіс зберігає посилання на клієнта щоб відповісти йому.

Рішення Mediator: всі учасники спілкуються тільки через посередника. Клієнт каже консьєржу
що потрібно — консьєрж знаходить потрібний сервіс, викликає його, і сам повідомляє клієнту про результат.
Ніхто з учасників не знає про існування одне одного.

---

## Учасники паттерну

```
«Mediator» інтерфейс         «Colleague» інтерфейси
ConciergeInterface            ClientInterface
  ├─ request(client,            ├─ getName(): string
  │    service, details)        ├─ receive(message): void
  └─ notify(client, msg)        └─ getMessages(): array

Конкретний медіатор          ServiceInterface
ConciergeMediator              └─ execute(details): string
  ├─ services[]: map
  ├─ addService(name, svc)
  ├─ request() → dispatch     Конкретні колеги
  └─ notify()  → deliver      Client
                              FlowerService
Типізація сервісів            TaxiService
ServiceName (enum)            HandymanService
  ├─ Flowers
  ├─ Taxi
  └─ Handyman
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс медіатора

`ConciergeInterface.php:7-9`
```php
interface ConciergeInterface {
    public function request(ClientInterface $client, ServiceName $service, array $details = []): void;
    public function notify(ClientInterface $client, string $message): void;
}
```

Медіатор знає про колег тільки через інтерфейси. `request()` — прийняти заявку.
`notify()` — доставити відповідь клієнту. Два чіткі напрямки: вхідне і вихідне.

---

### Крок 2 — Enum для імен сервісів

`ServiceName.php:5-10`
```php
enum ServiceName: string {
    case Flowers  = 'доставка квітів';
    case Taxi     = 'таксі';
    case Handyman = 'майстер на годину';
}
```

Замість рядків — типізований enum. Компілятор зловить друкарську помилку, IDE підкаже варіанти.
`->value` використовується тільки всередині `ConciergeMediator` для ключа масиву.

---

### Крок 3 — Інтерфейс сервісу (Colleague)

`ServiceInterface.php:7-9`
```php
interface ServiceInterface {
    public function execute(array $details): string;
}
```

Сервіс не знає про медіатора і про клієнта — він просто виконує роботу і повертає рядок.
Медіатор сам передає результат клієнту через `notify()`. Це ключове рішення:
без нього сервіс був би змушений викликати `$concierge->notify()` — зворотний зв'язок через посередника.

---

### Крок 4 — Конкретний медіатор (ConciergeMediator)

`ConciergeMediator.php:12-28`
```php
class ConciergeMediator implements ConciergeInterface {
    private array $services = [];   // ServiceName->value => ServiceInterface

    public function addService(ServiceName $name, ServiceInterface $service): self {
        $this->services[$name->value] = $service;
        return $this;
    }

    public function request(ClientInterface $client, ServiceName $service, array $details = []): void {
        $serviceName = $service->value;
        if (!isset($this->services[$serviceName])) {
            $this->notify($client, "На жаль, послуга «{$serviceName}» недоступна.");
            return;
        }
        $result = $this->services[$serviceName]->execute($details);
        $this->notify($client, $result);
    }

    public function notify(ClientInterface $client, string $message): void {
        $client->receive($message);
    }
}
```

`ConciergeMediator` — єдине місце де знають і про клієнтів, і про сервіси.
`addService()` приймає `ServiceName` явно — сервіс не зобов'язаний знати своє ім'я.

---

### Крок 5 — Клієнт (Colleague)

`Client.php:8-29`
```php
class Client implements ClientInterface {
    private array $messages = [];

    public function requestService(ServiceName $service, ConciergeInterface $concierge, array $details = []): void {
        $concierge->request($this, $service, $details);
    }

    public function receive(string $message): void {
        $this->messages[] = $message;
    }

    public function getMessages(): array { return $this->messages; }
}
```

Клієнт звертається тільки до медіатора — не знає який сервіс виконає заявку.
`receive()` накопичує вхідні повідомлення. `requestService()` не в `ClientInterface` —
медіатору не потрібно ініціювати запити від клієнта.

---

### Крок 6 — Як все працює в Demo

`Demo.php:20-33`

```
$request = function (Client $client, ServiceName $service, array $details) use ($concierge, &$output) {
    $before = count($client->getMessages());
    $output[] = "  {$client->getName()} замовляє: {$service->value}";
    $client->requestService($service, $concierge, $details);
    foreach (array_slice($client->getMessages(), $before) as $message) {
        $output[] = "    → {$message}";
    }
};

$request($ivan,  ServiceName::Taxi,     ['destination' => 'залізничний вокзал']);
$request($olena, ServiceName::Flowers,  ['address'     => 'вул. Незалежності, 1']);
$request($ivan,  ServiceName::Handyman, ['task'        => 'замінити кран']);
$request($olena, ServiceName::Taxi,     ['destination' => 'оперний театр']);

│  Іван замовляє: таксі
│    → Таксі подано, їдемо до: залізничний вокзал
│  Олена замовляє: доставка квітів
│    → Квіти доставлено на адресу: вул. Незалежності, 1
│  ...
```

---

## Потік виконання

```
Client                 ConciergeMediator            TaxiService
  │                           │                          │
  │  requestService(Taxi, ...) │                          │
  │──────────────────────────▶│                          │
  │                           │  execute(details)        │
  │                           │─────────────────────────▶│
  │                           │  "Таксі подано, їдемо до: залізничний вокзал"
  │                           │◀─────────────────────────│
  │                           │  notify(client, result)  │
  │  receive(message)         │                          │
  │◀──────────────────────────│                          │

Client ніколи не викликає TaxiService напряму.
TaxiService ніколи не викликає Client напряму.
Вся координація — через ConciergeMediator.
```

---

## Плюси та мінуси

```
┌──────────────────────────────────────────────────────┬──────────────────────────────────────────────────────┐
│                          +                           │                          -                           │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Усуває прямі залежності між колегами                 │ Медіатор може розрастися в "God Object"              │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Легко додати нового учасника (новий сервіс/клієнт)   │ Вся логіка взаємодії зосереджена в одному місці      │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Колеги стають повторно використовуваними             │ Складніше відстежити потік виконання                 │
├──────────────────────────────────────────────────────┼──────────────────────────────────────────────────────┤
│ Централізоване управління взаємодією                 │ Медіатор знає про всіх — висока зв'язність з ним     │
└──────────────────────────────────────────────────────┴──────────────────────────────────────────────────────┘
```

Застосовувати коли: кілька об'єктів взаємодіють складним чином, і прямі залежності
роблять систему важко змінюваною (UI-компоненти, чат-системи, диспетчери, сервіси готелю).