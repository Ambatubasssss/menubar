<?php
// secret.php
// This file contains the database connection.

$host = "localhost";
$user = "root";
$password = "";
$database = "menu_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed. Please check your XAMPP MySQL service and credentials. Error: " . mysqli_connect_error());
}

// Make sure special characters display correctly (recommended).
mysqli_set_charset($conn, "utf8mb4");
?>
