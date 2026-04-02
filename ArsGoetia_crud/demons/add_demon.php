<?php
include '../db.php';

if(isset($_POST['submit'])) {
    $name = $_POST['demon_name'];
    $title = $_POST['title'];
    $legions = $_POST['legions'];

    $conn->query("INSERT INTO demon (demon_name, title, legions)
                  VALUES ('$name', '$title', '$legions')");

    header("Location: demons.php");
}
?>
<div>
    <a href="../index.php">Home</a> |
    <a href="../rituals/rituals.php">Rituals</a> |
    <a href="../summoners/summoners.php">Summoners</a> |
    <a href="../demons/demons.php">Demons</a> |
    <a href="../sessions/sessions.php">Sessions</a> |
    <a href="../pacts/pacts.php">Pacts</a>
</div>
<hr>

<h2>Add Demon</h2>

<form method="POST">
    Name: <input type="text" name="demon_name"><br>
    Title: <input type="text" name="title"><br>
    Legions: <input type="number" name="legions"><br>
    <input type="submit" name="submit">
</form>