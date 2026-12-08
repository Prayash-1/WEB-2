<?php
class Sample {
    public $x = 15;
    private $y = 25;
    protected $z = 35;

    public function display() {
        echo "Public: $this->x <br>";
        echo "Private: $this->y <br>";
        echo "Protected: $this->z <br>";
    }

    private function hidden() {
        echo "Private method";
    }

    protected function check() {
        echo "Protected method";
    }
}

$item = new Sample();
echo $item->x . "<br>";
$item->display();
?>