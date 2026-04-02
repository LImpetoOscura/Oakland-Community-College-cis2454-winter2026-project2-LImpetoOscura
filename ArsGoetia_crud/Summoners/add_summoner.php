<?php
include '../db.php';

if(isset($_POST['submit'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $rank = $_POST['rank'];

    $conn->query("INSERT INTO summoner (first_name, last_name, rank)
                  VALUES ('$first', '$last', '$rank')");

    header("Location: summoners.php");
}
?>

<h2>Add Summoner</h2>

<form method="POST">
    First Name: <input type="text" name="first_name"><br>
    Last Name: <input type="text" name="last_name"><br>
    Rank: <input type="text" name="rank"><br>
    <input type="submit" name="submit">
</form>