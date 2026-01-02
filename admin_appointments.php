<?php

session_start();
include 'db_connect1.php'; 

?>

<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Appointments</title>
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f3f3f3;
      margin: 0;
      padding: 0;
    }

    h2 {
      text-align: center;
      color: #444;
      margin-top: 20px;
    }

    .container {
      width: 90%;
      max-width: 1000px;
      background: #fff;
      margin: 30px auto;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }

    th {
      background-color: #a38d53;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .btn-delete {
      background: crimson;
      color: white;
      padding: 6px 12px;
      text-decoration: none;
      border-radius: 5px;
    }

    .btn-delete:hover {
      background: darkred;
    }

    .back-link {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #a38d53;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>📅 Appointment Records</h2>

    <?php
    // ডিলিট বাটন চাপলে ডাটা ডিলিট হবে
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM appointments WHERE id = $id");
        echo "<p style='color:green;text-align:center;'>Appointment deleted successfully!</p>";
    }

    // ডাটাবেস থেকে ডাটা আনছে
    $sql = "SELECT * FROM appointments ORDER BY appointment_date DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Date</th><th>Message</th><th>Action</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['message']}</td>
                    <td><a class='btn-delete' href='?delete={$row['id']}' onclick='return confirm(\"Delete this appointment?\")'>Delete</a></td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p style='text-align:center;color:#555;'>No appointments found.</p>";
    }

    $conn->close();
    ?>

    <a href="about.php" class="back-link">← Back to About Page</a>
  </div>
</body>
</html>
