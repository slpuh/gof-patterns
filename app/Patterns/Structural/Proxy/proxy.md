# Паттерн Proxy

## Загальна теорія GoF

Proxy (Замісник) — структурний патерн, який надає об'єкт-замісник, що контролює доступ до іншого об'єкта. Proxy реалізує той самий інтерфейс, що й реальний об'єкт, тому клієнт не відрізняє замісника від оригіналу. Замісник перехоплює виклики і може виконувати додаткові дії до або після делегування до реального об'єкта: кешування, логування, контроль доступу, ліниву ініціалізацію. GoF виділяє кілька підвидів Proxy залежно від призначення.

---

## Завдання

Створіть до коду з прикладу Facade кешуючий проксі — тобто проксі, який перевіряє, чи вже був такий запит, і якщо був — віддає його зі своєї пам'яті. Якщо ні — поміщає його в пам'ять. Реалізовувати очищення кешу та відстеження часу доступу не треба.

---

## UML діаграма

```mermaid
classDiagram
    class SoapInterface {
        <<interface>>
        +call(method, params) mixed
    }

    class Soap {
        -client: SoapClient
        +__construct(wsdl, client)
        +call(method, params) mixed
    }

    class SoapProxy {
        -cache: array
        -wsdl: string
        -soap: SoapInterface
        +__construct(wsdl, soap)
        +call(method, params) mixed
        +isCached(method, params) bool
    }

    class CalculatorFacade {
        -connection: SoapInterface
        +__construct(connection)
        +add(a, b) int
        +subtract(a, b) int
        +multiply(a, b) int
        +divide(a, b) float
    }

    class Demo {
        +run()
    }

    SoapInterface <|.. Soap
    SoapInterface <|.. SoapProxy
    SoapProxy --> SoapInterface
    CalculatorFacade --> SoapInterface
    Demo ..> CalculatorFacade
    Demo ..> SoapProxy
```

---

## Навіщо потрібен Proxy?

Проблема: кожен виклик SOAP API — мережевий запит. `Add(15, 3)` завжди повертає 18 — навіщо щоразу звертатися до мережі? Потрібно кешувати результати, не змінюючи ні `Soap`, ні `CalculatorFacade`.

Без Proxy: або додати кеш прямо в `Soap` (порушує SRP), або у `Facade` (змішує логіку кешу з бізнес-логікою).

Рішення Proxy (Caching Proxy): `SoapProxy` реалізує той самий `SoapInterface`, що й `Soap`. Перехоплює виклики, кешує результати, при повторному виклику повертає кеш без мережі.

---

## Учасники паттерну

```
«Subject» інтерфейс      «RealSubject» — реальний об'єкт
SoapInterface            Soap implements SoapInterface
  └─ call(method, params)  └─ реальні SOAP запити

«Proxy»                   «Client»
SoapProxy implements SoapInterface  CalculatorFacade
  ├─ $cache: array                    └─ працює з SoapInterface
  ├─ $soap: ?SoapInterface              (не знає Proxy чи Soap)
  ├─ call() → кеш або делегує Soap
  └─ isCached(): bool (для Demo)
```

---

## Кроки реалізації

### Крок 1 — Інтерфейс (Subject)

`SoapInterface.php:5-8`
```php
interface SoapInterface {
    public function call(string $method, array $params): mixed;
}
```

Proxy і RealSubject реалізують один інтерфейс. Клієнт не бачить різниці.

---

### Крок 2 — Проксі з кешем

`SoapProxy.php:11-35`
```php
class SoapProxy implements SoapInterface {
    private array $cache = [];

    public function __construct(
        private readonly string $wsdl,
        private ?SoapInterface $soap = null   // лінива ініціалізація
    ) {}

    public function call(string $method, array $params): mixed {
        $cacheKey = md5(serialize([$method, $params]));  // унікальний ключ за методом + параметрами

        if (array_key_exists($cacheKey, $this->cache)) {
            return $this->cache[$cacheKey];  // HIT — повертаємо з кешу
        }

        $this->soap ??= new Soap($this->wsdl);  // створюємо Soap лише при першому промаху
        $result = $this->soap->call($method, $params);
        $this->cache[$cacheKey] = $result;  // MISS — зберігаємо і повертаємо
        return $result;
    }
}
```

Два патерни в одному: Proxy (перехоплення викликів) + Lazy Initialization (`Soap` створюється тільки коли дійсно потрібен).

---

### Крок 3 — Використання (прозорість)

`Demo.php:13-20`
```php
$proxy = new SoapProxy($url);
$calculator = new CalculatorFacade($proxy);  // Facade не знає, що це Proxy!

$calculator->add(15, 3)      // MISS → SOAP запит → результат 18 → зберегти в кеш
$calculator->add(15, 3)      // HIT  → з кешу, без мережі → 18
$calculator->subtract(15, 3) // MISS → SOAP запит → 12 → кеш
```

`Demo` використовує `$proxy->isCached()` щоб показати `[CACHE]` / `[SOAP]` — це для наочності. У реальному коді клієнт ніколи не викликає методи проксі напряму.

---

## Як все працює / Потік виконання

```
$calculator->add(15, 3)
  └─▶ CalculatorFacade::add(15, 3)
        └─▶ $this->connection->call('Add', ['intA' => 15, 'intB' => 3])
              └─▶ SoapProxy::call('Add', [...])
                    ├─ cacheKey = md5(serialize([...]))
                    ├─ [MISS] не знайдено в кеші
                    ├─▶ $this->soap = new Soap($wsdl)  // ліниво
                    ├─▶ $this->soap->call('Add', [...]) → 18
                    └─ зберігає в кеш, повертає 18

$calculator->add(15, 3)  // повторний виклик
  └─▶ SoapProxy::call('Add', [...])
        ├─ cacheKey = той самий md5
        └─ [HIT] повертає 18 з кешу (мережа не потрібна)
```

---

### Крок 4 — Ключ кешу

```php
$cacheKey = md5(serialize([$method, $params]));
```

```
serialize(['Add', ['intA' => 15, 'intB' => 3]]) → унікальний рядок
md5(...)                                         → компактний хеш
```

`Add(15, 3)` і `Add(3, 15)` дадуть різні ключі — правильно, результати різні. `Add(15, 3)` двічі — однаковий ключ — кеш працює.

---

## Типи Proxy

| Тип | Призначення |
|-----|-------------|
| Virtual Proxy | Відкладає створення важкого об'єкта (лінива ініціалізація) |
| Protection Proxy | Контролює доступ (перевірка прав) |
| Caching Proxy | Кешує результати (ця реалізація) |
| Remote Proxy | Приховує мережеву взаємодію |
| Logging Proxy | Додає логування без зміни оригіналу |

`SoapProxy` тут — Caching + Virtual (lazy Soap).

---

## Плюси та мінуси

| + | - |
|---|---|
| Додає поведінку (кеш, лог, права) без зміни коду | Додатковий клас-обгортка |
| Клієнт не знає про проксі — прозора заміна | Відповідь може бути застарілою (проблема інвалідації) |
| Принцип відкритості: нова поведінка без змін Soap | Ускладнює налагодження — запит може «зникнути» в кеші |

Застосовувати коли: потрібно додати cross-cutting поведінку (кеш, логи, контроль доступу) до об'єкта, не змінюючи його код і не порушуючи принцип єдиної відповідальності.