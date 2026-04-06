# Паттерн Facade

## Загальна теорія GoF

Facade (Фасад) — структурний патерн, який надає спрощений інтерфейс до складної підсистеми, бібліотеки або набору класів. Фасад не приховує підсистему повністю — клієнт може звертатися до неї напряму, — але пропонує зручний «вхід», що покриває більшість сценаріїв використання. Патерн зменшує залежність клієнтського коду від деталей реалізації підсистеми і спрощує тестування завдяки можливості підміни підсистеми через ін'єкцію залежностей.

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
    CalculatorFacade --> SoapInterface
    Demo ..> CalculatorFacade
```

---

## Навіщо потрібен Facade?

Проблема: робота з SOAP API вимагає створення `SoapClient`, знання WSDL, формату параметрів, імен методів, структури відповіді (`Add → AddResult`), обробки виключень. Це складна підсистема з деталями, які не цікавлять клієнта.

Без Facade: кожен виклик у клієнтському коді — кілька рядків низькорівневого коду з деталями протоколу.

Рішення Facade: створюється простий клас `CalculatorFacade` з методами `add()`, `subtract()`, `multiply()`, `divide()`. Клієнт не знає про SOAP, WSDL, `SoapClient`.

---

## Учасники паттерну

```
«Subsystem» — складна підсистема     «Facade» — спрощений інтерфейс
SoapInterface                        CalculatorFacade
Soap implements SoapInterface          ├─ add(int $a, int $b): int
  ├─ SoapClient (вбудований PHP)        ├─ subtract(int $a, int $b): int
  ├─ __soapCall()                       ├─ multiply(int $a, int $b): int
  └─ __getFunctions()                   └─ divide(int $a, int $b): float
```

---

## Кроки реалізації

### Крок 1 — Підсистема (Soap)

`Soap.php` — низькорівнева робота з SOAP:
- Створює `SoapClient` за WSDL URL
- Перевіряє, чи існує метод (`__getFunctions`)
- Викликає його (`__soapCall`)
- Витягує результат з відповіді (`$response->AddResult`)

Все це приховано від клієнта за Facade.

---

### Крок 2 — Фасад

`CalculatorFacade.php:5-55`
```php
class CalculatorFacade {
    private SoapInterface $connection;

    public function __construct(?SoapInterface $connection = null) {
        $this->connection = $connection ?? new Soap(self::SOAP_URL);
    }

    public function add(int $a, int $b): int {
        return $this->connection->call('Add', ['intA' => $a, 'intB' => $b]);
    }

    public function divide(int $a, int $b): float {
        if ($b === 0) throw new InvalidArgumentException('Ділення на нуль');
        return $this->connection->call('Divide', ['intA' => $a, 'intB' => $b]);
    }
    // ...
}
```

Фасад приймає `$connection` через конструктор — це дозволяє підміняти реалізацію (наприклад, передати `SoapProxy` замість `Soap`). Це робить Facade тестованим.

---

### Крок 3 — Використання

`Demo.php:14-35`
```php
$calculator = new CalculatorFacade();

$calculator->add(10, 3);       // → 13
$calculator->subtract(10, 3);  // → 7
$calculator->multiply(10, 3);  // → 30
$calculator->divide(10, 3);    // → 3.333...
```

Клієнт працює з 4 простими методами. SOAP, WSDL, `SoapClient` — невидимі.

---

## Як все працює / Потік виконання

```
Demo::run()
  └─▶ $calculator = new CalculatorFacade()
        └─▶ $this->connection = new Soap(SOAP_URL)

  └─▶ $calculator->add(10, 3)
        └─▶ $this->connection->call('Add', ['intA' => 10, 'intB' => 3])
              └─▶ Soap::call()
                    ├─▶ перевіряє доступні методи WSDL
                    └─▶ $client->__soapCall('Add', [...])
                          └─▶ повертає $response->AddResult → 13
```

---

## Зв'язок з Proxy

`CalculatorFacade` приймає `SoapInterface`. Це дозволяє передати `SoapProxy` (див. proxy.md) замість реального `Soap` — тоді повторні виклики беруться з кешу:

```php
$proxy = new SoapProxy($url);
$calculator = new CalculatorFacade($proxy);  // прозоро для фасаду
```

Facade + Proxy — часта комбінація: фасад спрощує, проксі додає кеш/логування.

---

## Плюси та мінуси

| + | - |
|---|---|
| Ізолює клієнтів від деталей підсистеми | Може стати «God object» при розростанні |
| Зменшує зв'язаність клієнт — підсистема | Не обмежує прямий доступ до підсистеми |
| Спрощує використання складних бібліотек/API | Додатковий шар — зайвий рівень непрямості |

Застосовувати коли: потрібно надати простий інтерфейс до складної підсистеми або шару.