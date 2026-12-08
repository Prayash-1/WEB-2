
<?php
abstract class Shape {
    abstract function area();
}

interface Printable {
    function printData();
}

class Rectangle extends Shape implements Printable {
    public $length = 20;
    public $breadth = 15;

    function area() {
        echo "Area: " .
        ($this->length * $this->breadth) . "<br>";
    }

    function printData() {
        echo "This is a rectangle <br>";
    }
}

$r = new Rectangle();
$r->area();
$r->printData();
?>