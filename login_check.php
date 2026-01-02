
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "jewellery_shop");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $_SESSION['admin'] = $username;
  header("Location: admin_orders.php");
} else {
  echo "<script>alert('Invalid Login!'); window.location.href='login.php';</script>";
}
?>
