<?php
include '../db.php';

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $name = $_POST['demon_name'];
    $title = $_POST['title'];
    $legions = $_POST['legions'];

    $conn->query("UPDATE demon 
                  SET demon_name='$name', title='$title', legions='$legions'
                  WHERE demon_id=$id");

    header("Location: demons.php");
}

$row = $conn->query("SELECT * FROM demon WHERE demon_id=$id")->fetch_assoc();
?>

<h2>Edit Demon Lord</h2>

<form method="POST">
    Name: <input type="text" name="demon_name" value="<?= $row['demon_name'] ?>"><br>
    Title: <input type="text" name="title" value="<?= $row['title'] ?>"><br>
    Legions: <input type="number" name="legions" value="<?= $row['legions'] ?>"><br>
    <input type="submit" name="update">
</form>