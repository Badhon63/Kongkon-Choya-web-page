<?php
require_once 'db_connect.php';

$product = $_POST['product'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$quantity = $_POST['quantity'];
$message = $_POST['message'];

$sql = "INSERT INTO orders (product, customer_name, email, phone, address, quantity, message) 
VALUES ('$product', '$name', '$email', '$phone', '$address', '$quantity', '$message')";

if ($conn->query($sql) === TRUE) {
   
    header("Location: thankyou.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
