<?php
$conn = new mysqli("db", "root", "root", "torneig");

if ($conn->connect_error) {
    die("Error connexió: " . $conn->connect_error);
}
?>
