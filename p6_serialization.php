<?php
class Student {
    public $name;
    public $age;
    public $course;

    public function __construct($name, $age, $course) {
        $this->name = $name;
        $this->age = $age;
        $this->course = $course;
    }
}

$student = new Student("Rahul", 20, "BCA");

echo "<h3>Serialization</h3>";
$serialized = serialize($student);
echo "Serialized Data: $serialized";

echo "<h3>Unserialization</h3>";
$unserialized = unserialize($serialized);
echo "Name: " . $unserialized->name . "<br>";
echo "Age: " . $unserialized->age . "<br>";
echo "Course: " . $unserialized->course . "<br>";
?>