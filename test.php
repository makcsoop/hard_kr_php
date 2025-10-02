<?php
// Автозагрузка классов
spl_autoload_register(function ($class) {
    $files = [
        'LoggerInterface.php',
        'Book.php',
        'PrintedBook.php',
        'EBook.php',
        'User.php',
        'Library.php'
    ];
    
    foreach ($files as $file) {
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

class LibraryTest {
    public static function runQuickTest() {
        echo "=== БЫСТРЫЙ ТЕСТ БИБЛИОТЕЧНОЙ СИСТЕМЫ ===\n\n";
        
        // Демонстрация статических методов и констант
        Library::demo();
        echo "\n";
        
        // Получаем экземпляр библиотеки (синглтон)
        $library = Library::getInstance();
        
        echo "--- Создание книг (наследование) ---\n";
        // Создаем книги разных типов (демонстрация наследования)
        $book1 = new PrintedBook(1, "PHP Основы", "Иван Петров", 300);
        $book2 = new EBook(2, "ООП в PHP", "Мария Сидорова", 5);
        $book3 = new PrintedBook(3, "Шаблоны проектирования", "Алексей Иванов", 450);
        $book4 = new EBook(4, "Базы данных", "Сергей Козлов", 8);
        
        $library->addBook($book1);
        $library->addBook($book2);
        $library->addBook($book3);
        $library->addBook($book4);
        
        echo "\n--- Создание пользователей ---\n";
        // Создаем пользователей
        $user1 = new User(1, "Анна Козлова");
        $user2 = new User(2, "Петр Смирнов");
        $user3 = new User(3, "Мария Иванова");
        
        $library->addUser($user1);
        $library->addUser($user2);
        $library->addUser($user3);
        
        echo "\n--- Демонстрация полиморфизма ---\n";
        // Демонстрация полиморфизма - разные типы книг имеют разные периоды выдачи
        foreach ([$book1, $book2] as $book) {
            echo "Книга: {$book->title} | Тип: {$book->getType()} | Период выдачи: {$book->getLoanPeriod()} дней\n";
        }
        
        echo "\n--- Тестирование выдачи книг ---\n";
        try {
            // Выдаем книги (демонстрация полиморфизма)
            $loan1 = $library->loanBook(1, 1); // Печатная книга - 30 дней
            echo "\n";
            $loan2 = $library->loanBook(2, 1); // Электронная книга - 14 дней
            echo "\n";
            
            // Пытаемся выдать третью книгу тому же пользователю
            $loan3 = $library->loanBook(3, 1); // Еще одна книга
            echo "\n";
            
        } catch (Exception $e) {
            echo "❌ Ошибка: " . $e->getMessage() . "\n\n";
        }
        
        echo "--- Показываем доступные книги ---\n";
        $library->showAvailableBooks();
        
        echo "\n--- Показываем активные выдачи ---\n";
        $library->showActiveLoans();
        
        echo "\n--- Тестирование возврата книги ---\n";
        try {
            $library->returnBook($loan1);
            echo "\n";
        } catch (Exception $e) {
            echo "❌ Ошибка: " . $e->getMessage() . "\n";
        }
        
        echo "--- Статистика библиотеки ---\n";
        $stats = $library->getStats();
        foreach ($stats as $key => $value) {
            if (is_array($value)) {
                echo ucfirst(str_replace('_', ' ', $key)) . ":\n";
                foreach ($value as $subKey => $subValue) {
                    echo "  - {$subKey}: {$subValue}\n";
                }
            } else {
                echo ucfirst(str_replace('_', ' ', $key)) . ": {$value}\n";
            }
        }
        
        echo "\n--- Демонстрация изменения статической переменной ---\n";
        echo "Старый лимит книг: " . User::$maxBooksPerUser . "\n";
        User::setMaxBooks(5);
        echo "Новый лимит книг: " . User::$maxBooksPerUser . "\n";
        
        echo "\n--- Демонстрация магических методов ---\n";
        echo "Строковое представление книги: " . $book1 . "\n";
        echo "Строковое представление пользователя: " . $user1 . "\n";
        echo "Доступ к защищенному свойству через __get: " . $book1->title . "\n";
        
        echo "\n--- Демонстрация статических счетчиков ---\n";
        echo "Всего создано книг: " . Book::getBookCount() . "\n";
        echo "Всего создано пользователей: " . User::getUserCount() . "\n";
        echo "Всего операций в библиотеке: " . Library::getOperationsCount() . "\n";
        
        echo "\n--- Демонстрация поиска книг ---\n";
        $searchResults = $library->searchBooks("PHP");
        echo "Найдено книг по запросу 'PHP': " . count($searchResults) . "\n";
        foreach ($searchResults as $book) {
            echo "  - {$book->title} ({$book->author})\n";
        }
        
        echo "\n=== ТЕСТ ЗАВЕРШЕН ===\n";
        echo "Общее время выполнения: " . date('H:i:s') . "\n";
    }
    
    public static function testEdgeCases() {
        echo "\n\n=== ТЕСТИРОВАНИЕ ГРАНИЧНЫХ СЛУЧАЕВ ===\n";
        $library = Library::getInstance();
        
        try {
            // Пытаемся выдать несуществующую книгу
            $library->loanBook(999, 1);
        } catch (Exception $e) {
            echo "✓ Корректная обработка несуществующей книги: " . $e->getMessage() . "\n";
        }
        
        try {
            // Пытаемся выдать книгу несуществующему пользователю
            $library->loanBook(1, 999);
        } catch (Exception $e) {
            echo "✓ Корректная обработка несуществующего пользователя: " . $e->getMessage() . "\n";
        }
        
        try {
            // Пытаемся вернуть несуществующую выдачу
            $library->returnBook(999);
        } catch (Exception $e) {
            echo "✓ Корректная обработка несуществующей выдачи: " . $e->getMessage() . "\n";
        }
        
        // Тестирование лимита книг
        $user = new User(99, "Тестовый пользователь");
        $library->addUser($user);
        
        // Создаем несколько книг для теста
        for ($i = 10; $i < 15; $i++) {
            $book = new PrintedBook($i, "Тестовая книга $i", "Автор $i", 100);
            $library->addBook($book);
        }
        
        // Выдаем максимальное количество книг
        for ($i = 10; $i < 13; $i++) {
            try {
                $library->loanBook($i, 99);
                echo "✓ Книга $i успешно выдана\n";
            } catch (Exception $e) {
                echo "❌ Неожиданная ошибка: " . $e->getMessage() . "\n";
            }
        }
        
        // Пытаемся выдать еще одну книгу (должна быть ошибка)
        try {
            $library->loanBook(13, 99);
        } catch (Exception $e) {
            echo "✓ Корректная обработка превышения лимита: " . $e->getMessage() . "\n";
        }
    }
}

// Запускаем тесты
LibraryTest::runQuickTest();
LibraryTest::testEdgeCases();