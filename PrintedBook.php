<?php
class PrintedBook extends Book {
    private $pages;

    public function __construct($id, $title, $author, $pages) {
        parent::__construct($id, $title, $author);
        $this->pages = $pages;
    }

    public function getLoanPeriod(): int {
        return 30;
    }

    public function getType(): string {
        return "Printed Book";
    }

    public function __toString() {
        return parent::__toString() . " [{$this->pages} pages]";
    }
}