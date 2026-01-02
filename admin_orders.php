<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
 
}
?>



<?php
$conn = new mysqli("localhost", "root", "", "jewellery_shop");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT * FROM orders";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Orders</title>
<style>
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  border: 1px solid #999;
  padding: 8px;
  text-align: left;
}
th {
  background: #b8860b;
  color: white;
}
</style>
</head>
<body>
<h2>All Orders</h2>

<table>
<tr>
  <th>ID</th>
  <th>Product</th>
  <th>Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>Address</th>
  <th>Qty</th>
  <th>Message</th>
  <th>Order Time</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['product'] ?></td>
  <td><?= $row['customer_name'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['phone'] ?></td>
  <td><?= $row['address'] ?></td>
  <td><?= $row['quantity'] ?></td>
  <td><?= $row['message'] ?></td>
  <td><?= $row['order_time'] ?></td>
</tr>
<?php } ?>

</table>
<a href="logout.php" style="margin-top:20px; display:block; color:red;">Logout</a>

</body>
</html>

<?php $conn->close(); ?>

