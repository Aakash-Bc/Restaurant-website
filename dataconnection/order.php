<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = ""; // Use your database password
$dbname = "restaurant_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$order_name = $_POST['order_name'];
$additional_food = $_POST['additional_food'];
$table_number = $_POST['table_number'];
$message = $_POST['message'];

// Validate name (letters and spaces only)
if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
    die("Invalid name format.");
}

// Validate phone number (starts with 9, followed by 8 or 7, and 10 digits long)
if (!preg_match("/^9[87][0-9]{8}$/", $phone)) {
    die("Invalid phone number format.");
}
//Validate the order of food
if (!preg_match("/^[a-zA-Z\s]+$/", $order_name)) {
    die("Invalid name format.");
}
// Validate additional_food (must be a non-negative number)
if (!is_numeric($additional_food) || $additional_food < 0) {
    die("Invalid value for additional food. It must be a non-negative number.");
}
// Validate table_number (must be between 1 and 20)
if (!is_numeric($table_number) || $table_number < 1 || $table_number > 20) {
    die("Invalid table number. It must be between 1 and 20.");
}
// Check if table number already exists in the database
$stmt = $conn->prepare("SELECT COUNT(*) FROM orders WHERE table_number = ?");
$stmt->bind_param("i", $table_number);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

if ($count > 0) {
    die("The table number is already in use. Please choose another table.");
}


// Prepare and bind
$stmt = $conn->prepare("INSERT INTO orders (name, phone_number, order_name, additional_food, table_number, message) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssiss", $name, $phone, $order_name, $additional_food, $table_number, $message);

// Execute the statement
if ($stmt->execute() === TRUE) {
    echo "Order placed successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>