<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "payments"; // ← replace with your real DB name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
