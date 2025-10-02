<?php
abstract class Book {
    protected $id;
    protected $title;
    protected $author;
    protected $isAvailable = true;
    
    public static $bookCount = 0;
    public const LIBRARY_NAME = "City Central Library";
    
    public function __construct($id, $title, $author) {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        self::$bookCount++;
    }

    public function __get($name) {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
    }

    public function __toString() {
        return "{$this->title} - {$this->author}";
    }

    // Публичные методы для работы с isAvailable
    public function isAvailable(): bool {
        return $this->isAvailable;
    }

    public function setAvailable(bool $available): void {
        $this->isAvailable = $available;
    }

    public static function getBookCount(): int {
        return self::$bookCount;
    }

    abstract public function getLoanPeriod(): int;
    abstract public function getType(): string;
}