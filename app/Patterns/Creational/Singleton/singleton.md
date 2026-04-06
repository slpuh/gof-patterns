# Паттерн Singleton

## Загальна теорія GoF

Singleton — породжуючий патерн, який гарантує, що клас має лише один екземпляр, і надає глобальну точку доступу до нього. GoF описують його як контроль над кількістю екземплярів класу через статичне поле та приватний конструктор. Варіація Multiton розширює ідею: не один екземпляр на клас, а один екземпляр на ключ — фактично реєстр одинаків.

---

## Завдання

Створіть клас, що допускає створення не більше 10 екземплярів себе і зберігає посилання на всі ці екземпляри.

---

## UML діаграма

```mermaid
classDiagram
    class DatabaseConnection {
        -MAX_CONNECTIONS: int$
        -connections: array$
        -host: string
        -database: string
        -__construct(host, database)
        -__clone()
        +__wakeup()
        +getInstance(host, database)$
        +getInstanceCount()$
        +resetInstances()$
    }
    DatabaseConnection --> DatabaseConnection : getInstance()
```

---

## Навіщо потрібен Singleton?

Проблема: DatabaseConnection — дорогий ресурс. Якщо щоразу створювати нове
з'єднання з БД, ми швидко вичерпаємо пул з'єднань. Потрібно гарантувати,
що з'єднання з конкретною БД створюється один раз і перевикористовується.

Крім того, безконтрольне створення з'єднань може перевищити ліміт — потрібен
глобальний лічильник та обмеження MAX_CONNECTIONS.

Рішення Singleton: клас сам контролює створення своїх екземплярів через
статичне поле та getInstance().

Реалізація тут — Multiton: не один екземпляр на весь клас, а один на ключ
(host:database). По суті — реєстр одинаків.

---

## Учасники паттерну

```
DatabaseConnection
  ├─ MAX_CONNECTIONS = 10        — константа обмеження
  ├─ $connections[]              — реєстр екземплярів (статичний)
  ├─ __construct()               — private
  ├─ __clone()                   — private (заборона клонування)
  ├─ __wakeup()                  — кидає Exception (заборона десеріалізації)
  └─ getInstance(host, db)       — єдина точка входу
```

---

## Кроки реалізації

**Крок 1 — Private constructor (заборона прямого створення)**

`DatabaseConnection.php:15-18`
```php
private function __construct(string $host, string $database)
{
    $this->host = $host;
    $this->database = $database;
}
```

Не можна написати `new DatabaseConnection()` ззовні.
Це ключове обмеження: тільки сам клас може створювати свої екземпляри.

---

**Крок 2 — getInstance() — єдина точка створення**

`DatabaseConnection.php:31-51`
```php
public static function getInstance(?string $host = null, ?string $database = null): ?self
{
    $key = $host . ':' . $database;     // ключ для Multiton

    if (isset(self::$connections[$key])) {
        return self::$connections[$key]; // вже є — повертаємо той самий об'єкт
    }

    if (self::getInstanceCount() >= self::MAX_CONNECTIONS) {
        return null;                     // ліміт досягнуто
    }

    if ($host === null || $database === null) {
        throw new \InvalidArgumentException("To create a connection, you need a host and a database.");
    }

    $connection = new self($host, $database);    // єдине місце з new
    self::$connections[$key] = $connection;
    return $connection;
}
```

Логіка: спочатку шукаємо в реєстрі → перевіряємо ліміт → створюємо і зберігаємо.

---

**Крок 3 — Захист від обходу патерну**

`DatabaseConnection.php:21-29`
```php
private function __clone() {}   // заборона: clone $conn створить другий екземпляр

public function __wakeup()
{
    throw new Exception("Deserialization not available");
    // unserialize() міг би створити новий об'єкт в обхід getInstance()
}
```

Три шляхи створити об'єкт у PHP — `new`, `clone`, `unserialize`. Всі три заблоковані.

---

**Крок 4 — Multiton: реєстр одинаків**

Класичний Singleton: один екземпляр на клас.
Multiton (ця реалізація): один екземпляр на ключ.

```php
$db1 = DatabaseConnection::getInstance('localhost', 'users');
$db2 = DatabaseConnection::getInstance('localhost', 'users');   // той самий об'єкт!
$db3 = DatabaseConnection::getInstance('remote', 'analytics'); // новий об'єкт

var_dump($db1 === $db2);   // true
var_dump($db1 === $db3);   // false
```

Ключ формується як `'host:database'`. Два запити з однаковим ключем
повертають один і той самий екземпляр.

---

**Крок 5 — Обмеження MAX_CONNECTIONS**

`DatabaseConnection.php:9`
```php
private const MAX_CONNECTIONS = 10;
```

При спробі створити 11-е з'єднання `getInstance()` поверне `null`.
Клієнт зобов'язаний перевіряти результат:

```php
$conn = DatabaseConnection::getInstance('host11', 'db11');
if ($conn === null) {
    // ліміт досягнуто, обробляємо помилку
}
```

---

## Як все працює / Потік виконання

**Перевірка та скидання (для тестів)**

`DatabaseConnection.php:54-62`
```php
public static function getInstanceCount(): int
{
    return count(self::$connections);
}

public static function resetInstances(): void
{
    self::$connections = [];   // тільки для тестів!
}
```

`resetInstances()` порушує ідею патерну, але необхідний для ізольованих тестів.
У production коді його використовувати не варто.

---

**Чому Singleton критикують**

1. Глобальний стан — `$connections` живе впродовж всього запиту.
   Будь-який код може отримати той самий об'єкт і змінити його стан.

2. Складність тестування — без `resetInstances()` не можна ізолювати тести.
   Синглтони «переносять» стан між тестами.

3. Приховані залежності — метод не оголошує залежність від `DatabaseConnection`
   в сигнатурі, але використовує всередині через `getInstance()`.

Альтернатива: DI-контейнер реєструє `DatabaseConnection` як singleton —
той самий ефект, але без жорсткого зв'язку і проблем з тестуванням.

---

## Плюси та мінуси

| + | - |
|---|---|
| Гарантує єдиний екземпляр (per key) | Глобальний стан — hidden dependency |
| Контрольований ліміт ресурсів (MAX_CONNECTIONS) | Складно тестувати без спеціального скидання |
| Ліниве ініціювання — створюється лише за потреби | Порушує Single Responsibility (сам керує собою) |

Застосовувати коли: дійсно потрібен один екземпляр ресурсу (connection pool,
logger, config) — і лише якщо DI-контейнер недоступний або надлишковий.