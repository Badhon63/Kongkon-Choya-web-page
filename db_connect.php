<?php
$host     = getenv('DB_HOST')     ?: 'localhost';
$username = getenv('DB_USER')     ?: 'root';
$password = getenv('DB_PASS')     ?: (getenv('DB_PASSWORD') ?: '');
$dbname   = getenv('DB_NAME')     ?: 'jewellery_shop';
$port     = getenv('DB_PORT')     ?: 3306;

// Create connection
$conn = new mysqli($host, $username, $password, $dbname, (int)$port);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
