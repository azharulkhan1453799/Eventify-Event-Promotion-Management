<?php
$conn = new mysqli('localhost', 'root', '', 'secureci_securecities');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
