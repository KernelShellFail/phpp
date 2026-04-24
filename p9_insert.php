<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "mydatabase";

$conn = new mysqli($server, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = "John Doe";
$email = "john@email.com";
$mobile = "9876543210";

$sql = "INSERT INTO users (name, email, mobile) VALUES ('$name', '$email', '$mobile')";

if ($conn->query($sql) === TRUE) {
    echo "Record inserted successfully. ID: " . $conn->insert_id;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>