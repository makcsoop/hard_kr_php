<?php
class Library implements LoggerInterface {
    private $books = [];
    private $users = [];
    private $loans = [];
    
    private static $instance = null;
    public static $totalOperations = 0;

    private function __construct() {}
    
    public static function getInstance(): Library {
        if (self::$instance === null) {
            self::$instance = new Library();
        }
        return self::$instance;
    }

    public function log($message) {
        $time = self::getCurrentTime();
        echo "[{$time}] {$message}\n";
        self::$totalOperations++;
    }

    public static function getCurrentTime() {
        return date('H:i:s');
    }

    public static function getOperationsCount(): int {
        return self::$totalOperations;
    }

    public static function demo() {
        echo "=== Демонстрация работы библиотеки ===\n";
        echo "Название библиотеки: " . Book::LIBRARY_NAME . "\n";
        echo "Максимум книг на пользователя: " . User::$maxBooksPerUser . "\n";
        echo "Типы пользователей: " . implode(', ', User::USER_TYPES) . "\n";
        echo "Создано книг: " . Book::getBookCount() . "\n";
        echo "Создано пользователей: " . User::getUserCount() . "\n";
    }

    public function addBook(Book $book) {
        $this->books[$book->id] = $book;
        $this->log("Добавлена книга: {$book->title} ({$book->getType()})");
    }

    public function addUser(User $user) {
        $this->users[$user->id] = $user;
        $this->log("Добавлен пользователь: {$user->name}");
    }

    public function loanBook($bookId, $userId) {
        if (!isset($this->books[$bookId])) {
            throw new Exception("Книга не найдена");
        }
        if (!isset($this->users[$userId])) {
            throw new Exception("Пользователь не найден");
        }

        $book = $this->books[$bookId];
        $user = $this->users[$userId];

        // Используем методы вместо прямого доступа к свойствам
        if (!$book->isAvailable()) {
            throw new Exception("Книга '{$book->title}' уже выдана");
        }
        if (!$user->canBorrowMore()) {
            throw new Exception("Пользователь {$user->name} достиг лимита книг");
        }

        // Выдаем книгу через методы
        $book->setAvailable(false);
        $user->borrowBook($bookId);
        
        $loanId = count($this->loans) + 1;
        $this->loans[$loanId] = [
            'id' => $loanId,
            'book_id' => $bookId,
            'user_id' => $userId,
            'book' => $book,
            'user' => $user,
            'loan_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime("+{$book->getLoanPeriod()} days"))
        ];

        $this->log("Книга '{$book->title}' выдана пользователю {$user->name}");
        $this->log("Срок возврата: {$this->loans[$loanId]['due_date']} (период: {$book->getLoanPeriod()} дней)");
        
        return $loanId;
    }

    public function returnBook($loanId) {
        if (!isset($this->loans[$loanId])) {
            throw new Exception("Запись о выдаче не найдена");
        }

        $loan = $this->loans[$loanId];
        $bookId = $loan['book_id'];
        $userId = $loan['user_id'];

        // Используем методы вместо прямого доступа
        $this->books[$bookId]->setAvailable(true);
        $this->users[$userId]->returnBook($bookId);
        
        unset($this->loans[$loanId]);

        $this->log("Книга '{$this->books[$bookId]->title}' возвращена пользователем {$this->users[$userId]->name}");
    }

    public function getStats() {
        $totalBooks = count($this->books);
        $availableBooks = count(array_filter($this->books, function($book) {
            return $book->isAvailable();
        }));
        $activeLoans = count($this->loans);

        return [
            'total_books' => $totalBooks,
            'available_books' => $availableBooks,
            'active_loans' => $activeLoans,
            'total_users' => User::getUserCount(),
            'books_created' => Book::getBookCount(),
            'total_operations' => self::getOperationsCount(),
            'book_types' => $this->getBookTypesStats(),
            'users_with_books' => $this->getUsersWithBooksCount()
        ];
    }

    private function getBookTypesStats() {
        $stats = [];
        foreach ($this->books as $book) {
            $type = $book->getType();
            if (!isset($stats[$type])) {
                $stats[$type] = 0;
            }
            $stats[$type]++;
        }
        return $stats;
    }

    private function getUsersWithBooksCount() {
        $count = 0;
        foreach ($this->users as $user) {
            if ($user->getLoanedBooksCount() > 0) {
                $count++;
            }
        }
        return $count;
    }

    public function showAvailableBooks() {
        $availableBooks = array_filter($this->books, function($book) {
            return $book->isAvailable();
        });

        if (empty($availableBooks)) {
            $this->log("Нет доступных книг");
            return;
        }

        $this->log("Доступные книги (" . count($availableBooks) . "):");
        foreach ($availableBooks as $book) {
            echo "  📚 {$book} | Тип: {$book->getType()} | Период: {$book->getLoanPeriod()} дней\n";
        }
    }

    public function showActiveLoans() {
        if (empty($this->loans)) {
            $this->log("Нет активных выдач");
            return;
        }

        $this->log("Активные выдачи (" . count($this->loans) . "):");
        foreach ($this->loans as $loan) {
            $status = $loan['due_date'] < date('Y-m-d') ? "❌ ПРОСРОЧЕНО" : "✅ Активно";
            echo "  🔖 ID выдачи: {$loan['id']} | Книга: {$loan['book']->title} | Пользователь: {$loan['user']->name}\n";
            echo "     Срок: {$loan['due_date']} | {$status}\n";
        }
    }

    // Новый метод для поиска книг
    public function searchBooks($query) {
        $results = [];
        foreach ($this->books as $book) {
            if (stripos($book->title, $query) !== false || 
                stripos($book->author, $query) !== false) {
                $results[] = $book;
            }
        }
        return $results;
    }
}