<?php include 'db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM partits WHERE id=$id");

header("Location: partits.php");
