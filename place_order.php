<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jewellery_shop"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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
