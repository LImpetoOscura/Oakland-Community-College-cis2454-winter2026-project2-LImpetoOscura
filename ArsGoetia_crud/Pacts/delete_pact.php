<?php
include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM pact WHERE pact_id=$id";
$conn->query($sql);

header("Location: pacts.php");
?>