<?php
include '../db.php';

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $rank = $_POST['rank'];

    $conn->query("UPDATE summoner 
                  SET first_name='$first', last_name='$last', rank='$rank'
                  WHERE summoner_id=$id");

    header("Location: summoners.php");
}

$row = $conn->query("SELECT * FROM summoner WHERE summoner_id=$id")->fetch_assoc();
?>

<h2>Edit Summoner</h2>

<form method="POST">
    First Name: <input type="text" name="first_name" value="<?= $row['first_name'] ?>"><br>
    Last Name: <input type="text" name="last_name" value="<?= $row['last_name'] ?>"><br>
    Rank: <input type="text" name="rank" value="<?= $row['rank'] ?>"><br>
    <input type="submit" name="update">
</form>