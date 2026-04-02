<?php
include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM summoner WHERE summoner_id=$id";
$conn->query($sql);

header("Location: summoners.php");
?>