<?php
include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM ritual WHERE ritual_id=$id";
$conn->query($sql);

header("Location: rituals.php");
?>