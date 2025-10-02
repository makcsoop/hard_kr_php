<?php
class User {
    protected $id;
    protected $name;
    protected $loanedBooks = [];

    public static $userCount = 0;
    public static $maxBooksPerUser = 3;
    public const USER_TYPES = ['student', 'teacher', 'guest'];

    public function __construct($id, $name) {
        $this->id = $id;
        $this->name = $name;
        self::$userCount++;
    }

    public function __get($name) {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
    }

    public function canBorrowMore(): bool {
        return count($this->loanedBooks) < self::$maxBooksPerUser;
    }

    public function hasBook($bookId): bool {
        return in_array($bookId, $this->loanedBooks);
    }

    public function borrowBook($bookId) {
        if (!$this->hasBook($bookId)) {
            $this->loanedBooks[] = $bookId;
        }
    }

    public function returnBook($bookId) {
        $key = array_search($bookId, $this->loanedBooks);
        if ($key !== false) {
            unset($this->loanedBooks[$key]);
            $this->loanedBooks = array_values($this->loanedBooks);
        }
    }

    public function getLoanedBooksCount(): int {
        return count($this->loanedBooks);
    }

    public static function getUserCount(): int {
        return self::$userCount;
    }

    public static function setMaxBooks($max) {
        self::$maxBooksPerUser = $max;
    }

    public function __toString() {
        return "{$this->name} (ID: {$this->id})";
    }
}