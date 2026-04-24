<?php
class Customer {
    public $name;
    public $email;
    public $phone;

    public function __construct($name, $email, $phone) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    public function getCustomerDetails() {
        return "Name: $this->name, Email: $this->email, Phone: $this->phone";
    }
}

class Order extends Customer {
    public $orderId;
    public $product;
    public $price;
    public $cancelled;

    public function __construct($name, $email, $phone, $orderId, $product, $price) {
        parent::__construct($name, $email, $phone);
        $this->orderId = $orderId;
        $this->product = $product;
        $this->price = $price;
        $this->cancelled = false;
    }

    public function getOrderDetails() {
        return "Order ID: $this->orderId, Product: $this->product, Price: $this->price";
    }

    public function cancelOrder() {
        $this->cancelled = true;
        return "Order cancelled successfully";
    }

    public function getCancellationStatus() {
        return $this->cancelled ? "Order is Cancelled" : "Order is Active";
    }
}

$customer = new Order("John Doe", "john@email.com", "9876543210", "ORD001", "Laptop", 50000);

echo "<h3>Customer Details</h3>";
echo $customer->getCustomerDetails();

echo "<h3>Order Details</h3>";
echo $customer->getOrderDetails();

echo "<h3>Cancellation Status</h3>";
echo $customer->getCancellationStatus();

echo "<h3>Cancel Order</h3>";
echo $customer->cancelOrder();

echo "<h3>Updated Status</h3>";
echo $customer->getCancellationStatus();
?>