<?php
$host = 'localhost';
$dbname = 'nhgroup';
$username = 'nhgroup';
$password = 'Atif78600$';

// 1. PDO Connection (For PDO queries)
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("PDO Database connection failed: " . $e->getMessage());
}

// 2. MySQLi Connection (For login.php & mysqli queries like $conn)
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("MySQLi Database connection failed: " . mysqli_connect_error());
}

// Set charset for MySQLi
mysqli_set_charset($conn, "utf8mb4");
?>