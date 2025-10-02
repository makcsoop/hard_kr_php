<?php
interface LoggerInterface {
    public function log($message);
    public static function getCurrentTime();
}