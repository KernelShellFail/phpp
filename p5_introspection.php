<?php
class Product {
    public $name;
    private $price;
    protected $category;

    public function __construct($name, $price, $category) {
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
    }

    public function display() {
        echo "Product: $this->name";
    }
}

$obj = new Product("Laptop", 50000, "Electronics");

echo "<h3>Introspection in PHP</h3>";

echo "<h4>Class Name: " . get_class($obj) . "</h4>";

echo "<h4>Class Methods:</h4>";
$methods = get_class_methods($obj);
foreach ($methods as $method) {
    echo "$method<br>";
}

echo "<h4>Class Properties:</h4>";
$properties = get_object_vars($obj);
foreach ($properties as $key => $value) {
    echo "$key => $value<br>";
}

echo "<h4>Check if Method Exists: " . (method_exists($obj, "display") ? "Yes" : "No") . "</h4>";

echo "<h4>Check if Property Exists: " . (property_exists($obj, "name") ? "Yes" : "No") . "</h4>";

echo "<h4>Get Parent Class: " . get_parent_class($obj) . "</h4>";
?>