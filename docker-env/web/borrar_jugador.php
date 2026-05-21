<?php include 'db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM jugadors WHERE id=$id");

header("Location: jugadors.php");
