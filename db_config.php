<?php
// includes/dbconfig.php
// Update these values with your Bluehost MySQL credentials after creating a database.
$host = 'localhost';
$db   = 'test1';
$user = 'root';
$pass = '';
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
?>
