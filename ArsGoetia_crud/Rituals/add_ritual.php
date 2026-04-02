<?php
include '../db.php';

if(isset($_POST['submit'])) {
    $name = $_POST['ritual_name'];
    $difficulty = $_POST['difficulty'];

    $sql = "INSERT INTO ritual (ritual_name, difficulty)
            VALUES ('$name', '$difficulty')";
    $conn->query($sql);

    header("Location: rituals.php");
}
?>

<h2>Add Ritual</h2>

<form method="POST">
    Ritual Name: <input type="text" name="ritual_name"><br>
    Difficulty: <input type="text" name="difficulty"><br>
    <input type="submit" name="submit" value="Add Ritual">
</form>