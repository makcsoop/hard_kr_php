<?php
class EBook extends Book {
    private $fileSize;

    public function __construct($id, $title, $author, $fileSize) {
        parent::__construct($id, $title, $author);
        $this->fileSize = $fileSize;
    }

    public function getLoanPeriod(): int {
        return 14;
    }

    public function getType(): string {
        return "E-Book";
    }

    public function __toString() {
        return parent::__toString() . " [{$this->fileSize}MB]";
    }
}