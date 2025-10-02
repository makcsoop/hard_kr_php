# Техническое задание: Система управления библиотекой на PHP с ООП

## 📋 Общее описание

Разработать объектно-ориентированную систему управления библиотекой на PHP, демонстрирующую все основные принципы ООП. Система должна обеспечивать учет книг, пользователей и операций выдачи/возврата.

## 🎯 Цели обучения

- Практическое применение принципов ООП
- Работа с интерфейсами и абстрактными классами
- Использование статических методов и переменных
- Реализация инкапсуляции и полиморфизма

## 📁 Структура файлов

```
LibrarySystem/
├── LoggerInterface.php
├── Book.php
├── PrintedBook.php
├── EBook.php
├── User.php
├── Library.php
└── test.php
```

## 🔧 Детальная спецификация классов

### 1. `LoggerInterface.php`

**Назначение**: Интерфейс для логирования операций

```php
interface LoggerInterface {
    // Публичный метод для записи логов
    public function log($message);
    
    // Статический метод для получения текущего времени
    public static function getCurrentTime();
}
```

**Методы:**
- `log($message): void` - запись сообщения в лог
- `getCurrentTime(): string` - получение текущего времени (статический)

---

### 2. `Book.php` - Абстрактный класс

**Назначение**: Базовый абстрактный класс для всех типов книг

```php
abstract class Book {
    // ЗАЩИЩЕННЫЕ СВОЙСТВА (инкапсуляция)
    protected $id;          // ID книги
    protected $title;       // Название книги
    protected $author;      // Автор книги
    protected $isAvailable; // Доступность книги (true/false)
    
    // СТАТИЧЕСКИЕ ПЕРЕМЕННЫЕ (public)
    public static $bookCount = 0; // Счетчик созданных книг
    
    // КОНСТАНТЫ (public)
    public const LIBRARY_NAME = "City Central Library";
}
```

**Методы:**

| Метод | Тип | Видимость | Назначение |
|-------|-----|-----------|------------|
| `__construct($id, $title, $author)` | Магический | public | Инициализация книги |
| `__get($name)` | Магический | public | Доступ к свойствам |
| `__toString()` | Магический | public | Строковое представление |
| `getBookCount(): int` | Статический | public | Получить количество книг |
| `getLoanPeriod(): int` | Абстрактный | public | Получить период выдачи |
| `getType(): string` | Абстрактный | public | Получить тип книги |

---

### 3. `PrintedBook.php` - Класс печатной книги

**Назначение**: Конкретный класс для печатных книг

```php
class PrintedBook extends Book {
    // ПРИВАТНОЕ СВОЙСТВО
    private $pages; // Количество страниц
}
```

**Методы:**

| Метод | Тип | Видимость | Назначение |
|-------|-----|-----------|------------|
| `__construct($id, $title, $author, $pages)` | Магический | public | Инициализация с страницами |
| `getLoanPeriod(): int` | Реализация | public | Возвращает 30 дней |
| `getType(): string` | Реализация | public | Возвращает "Printed Book" |
| `__toString()` | Переопределение | public | Строковое представление с страницами |

---

### 4. `EBook.php` - Класс электронной книги

**Назначение**: Конкретный класс для электронных книг

```php
class EBook extends Book {
    // ПРИВАТНОЕ СВОЙСТВО
    private $fileSize; // Размер файла в MB
}
```

**Методы:**

| Метод | Тип | Видимость | Назначение |
|-------|-----|-----------|------------|
| `__construct($id, $title, $author, $fileSize)` | Магический | public | Инициализация с размером файла |
| `getLoanPeriod(): int` | Реализация | public | Возвращает 14 дней |
| `getType(): string` | Реализация | public | Возвращает "E-Book" |
| `__toString()` | Переопределение | public | Строковое представление с размером |

---

### 5. `User.php` - Класс пользователя

**Назначение**: Класс для управления пользователями библиотеки

```php
class User {
    // ЗАЩИЩЕННЫЕ СВОЙСТВА
    protected $id;           // ID пользователя
    protected $name;         // Имя пользователя
    protected $loanedBooks;  // Массив ID взятых книг
    
    // СТАТИЧЕСКИЕ ПЕРЕМЕННЫЕ (public)
    public static $userCount = 0;        // Счетчик пользователей
    public static $maxBooksPerUser = 3;  // Максимум книг на пользователя
    
    // КОНСТАНТЫ (public)
    public const USER_TYPES = ['student', 'teacher', 'guest'];
}
```

**Методы:**

| Метод | Тип | Видимость | Назначение |
|-------|-----|-----------|------------|
| `__construct($id, $name)` | Магический | public | Инициализация пользователя |
| `__get($name)` | Магический | public | Доступ к свойствам |
| `__toString()` | Магический | public | Строковое представление |
| `canBorrowMore(): bool` | Обычный | public | Проверка лимита книг |
| `borrowBook($bookId)` | Обычный | public | Взять книгу |
| `returnBook($bookId)` | Обычный | public | Вернуть книгу |
| `getUserCount(): int` | Статический | public | Получить количество пользователей |
| `setMaxBooks($max)` | Статический | public | Установить лимит книг |

---

### 6. `Library.php` - Основной класс библиотеки

**Назначение**: Главный класс, реализующий логику работы библиотеки

```php
class Library implements LoggerInterface {
    // ПРИВАТНЫЕ СВОЙСТВА
    private $books;  // Массив книг [id => Book]
    private $users;  // Массив пользователей [id => User]
    private $loans;  // Массив выдач [id => loan_data]
    
    // СТАТИЧЕСКИЕ ПЕРЕМЕННЫЕ
    private static $instance = null;      // Для синглтона (private)
    public static $totalOperations = 0;   // Счетчик операций (public)
}
```

**Методы:**

| Метод | Тип | Видимость | Назначение |
|-------|-----|-----------|------------|
| `__construct()` | Магический | private | Приватный конструктор (синглтон) |
| `getInstance(): Library` | Статический | public | Получить экземпляр библиотеки |
| `log($message)` | Реализация интерфейса | public | Логирование операций |
| `getCurrentTime()` | Статический | public | Получить текущее время |
| `getOperationsCount(): int` | Статический | public | Получить счетчик операций |
| `demo()` | Статический | public | Демонстрация работы |
| `addBook(Book $book)` | Обычный | public | Добавить книгу в библиотеку |
| `addUser(User $user)` | Обычный | public | Добавить пользователя |
| `loanBook($bookId, $userId)` | Обычный | public | Выдать книгу пользователю |
| `returnBook($loanId)` | Обычный | public | Принять возврат книги |
| `getStats(): array` | Обычный | public | Получить статистику |
| `showAvailableBooks()` | Обычный | public | Показать доступные книги |

---

### 7. `test.php` - Тестирующий класс

**Назначение**: Демонстрация работы системы и тестирование функционала

```php
class LibraryTest {
    // СТАТИЧЕСКИЙ МЕТОД
    public static function runQuickTest() // Запуск всех тестов
}
```

## 🎯 Принципы ООП в реализации

### 1. **Наследование**
```php
PrintedBook extends Book
EBook extends Book
```

### 2. **Абстракция**
```php
abstract class Book
abstract public function getLoanPeriod(): int
abstract public function getType(): string
```

### 3. **Полиморфизм**
```php
// Разная реализация в наследниках
PrintedBook::getLoanPeriod() // returns 30
EBook::getLoanPeriod()       // returns 14

// Разное поведение методов
PrintedBook::__toString() // включает количество страниц
EBook::__toString()       // включает размер файла
```

### 4. **Инкапсуляция**
```php
protected $id;     // доступ только в классе и наследниках
private $books;    // доступ только в классе
public static $var // доступ отовсюду
```

### 5. **Магические методы**
```php
__construct() // инициализация объекта
__get()       // доступ к свойствам
__toString()  // строковое представление объекта
```

### 6. **Статические элементы**
```php
// Статические переменные
public static $bookCount = 0;
public static $userCount = 0;

// Статические методы
public static function getBookCount(): int
public static function getUserCount(): int

// Константы
public const LIBRARY_NAME = "..."
public const USER_TYPES = [...]
```

### 7. **Интерфейсы**
```php
class Library implements LoggerInterface
// Обязательная реализация:
// - log($message)
// - getCurrentTime()
```

## 📊 Области видимости и свойства

### Статические переменные:

| Переменная | Класс | Видимость | Назначение |
|------------|-------|-----------|------------|
| `$bookCount` | Book | public | Счетчик созданных книг |
| `$userCount` | User | public | Счетчик пользователей |
| `$maxBooksPerUser` | User | public | Лимит книг на пользователя |
| `$totalOperations` | Library | public | Счетчик операций |
| `$instance` | Library | private | Экземпляр синглтона |

### Константы:

| Константа | Класс | Видимость | Значение |
|-----------|-------|-----------|----------|
| `LIBRARY_NAME` | Book | public | "City Central Library" |
| `USER_TYPES` | User | public | ['student', 'teacher', 'guest'] |

### Свойства объектов:

| Свойство | Класс | Видимость | Тип | Назначение |
|----------|-------|-----------|-----|------------|
| `$id, $title, $author, $isAvailable` | Book | protected | mixed | Основные данные книги |
| `$pages` | PrintedBook | private | int | Количество страниц |
| `$fileSize` | EBook | private | float | Размер файла в MB |
| `$id, $name, $loanedBooks` | User | protected | mixed | Данные пользователя |
| `$books, $users, $loans` | Library | private | array | Коллекции данных |

## 🧪 Тестовый сценарий

### 1. **Инициализация системы**
```php
$library = Library::getInstance();
Library::demo();
```

### 2. **Создание книг разных типов**
```php
$book1 = new PrintedBook(1, "PHP Основы", "Иван Петров", 300);
$book2 = new EBook(2, "ООП в PHP", "Мария Сидорова", 5);
```

### 3. **Создание пользователей**
```php
$user1 = new User(1, "Анна Козлова");
$user2 = new User(2, "Петр Смирнов");
```

### 4. **Операции выдачи/возврата**
```php
$loan1 = $library->loanBook(1, 1); // Выдача
$library->returnBook($loan1);      // Возврат
```

### 5. **Проверка статистики**
```php
$stats = $library->getStats();
$library->showAvailableBooks();
```

### 6. **Демонстрация статических методов**
```php
echo "Всего книг: " . Book::getBookCount();
echo "Всего пользователей: " . User::getUserCount();
```

## ⏱️ Оценка времени выполнения

| Этап | Время |
|------|-------|
| Анализ и планирование | 15 минут |
| Реализация интерфейса | 5 минут |
| Реализация абстрактного класса | 10 минут |
| Реализация конкретных классов | 15 минут |
| Реализация класса пользователя | 10 минут |
| Реализация основной логики | 20 минут |
| Тестирование и отладка | 15 минут |
| **Итого** | **90 минут** |

## ✅ Критерии успешного выполнения

- [ ] Все файлы созданы согласно структуре
- [ ] Все классы реализованы с указанной областью видимости
- [ ] Принципы ООП продемонстрированы на практике
- [ ] Статические методы и переменные используются корректно
- [ ] Интерфейс LoggerInterface полностью реализован
- [ ] Система работает без ошибок
- [ ] Тестовый сценарий выполняется успешно
- [ ] Демонстрируется полиморфизм через разные периоды выдачи
- [ ] Реализована инкапсуляция через protected/private свойства
- [ ] Используются магические методы для удобства работы

---

Это ТЗ обеспечивает полное понимание того, что должно быть реализовано в каждом файле, какие методы и свойства необходимы, и как они должны взаимодействовать между собой.