<?php
include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM demon WHERE demon_id=$id";
$conn->query($sql);

header("Location: demons.php");
?>