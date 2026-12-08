<?php
class Member {
    public $fullName;
    public $years;

    function printInfo() {
        echo "Name: $this->fullName <br>";
        echo "Age: $this->years <br>";
    }
}

class Learner extends Member {
    public $program;

    function printLearner() {
        $this->printInfo();
        echo "Program: $this->program <br>";
    }
}

class Instructor extends Member {
    public $topic;

    function printInstructor() {
        $this->printInfo();
        echo "Topic: $this->topic <br>";
    }
}

$learner = new Learner();
$learner->fullName = "Sita";
$learner->years = 21;
$learner->program = "BIT";
$learner->printLearner();

echo "<hr>";

$instructor = new Instructor();
$instructor->fullName = "Gita";
$instructor->years = 38;
$instructor->topic = "OOP";
$instructor->printInstructor();
?>