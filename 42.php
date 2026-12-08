<?php
class Tracker {
    public static $hits = 0;

    static function increment() {
        self::$hits++;
    }

    static function show() {
        echo "Hits: " . self::$hits;
    }
}

Tracker::increment();
Tracker::increment();
Tracker::increment();

Tracker::show();
?>