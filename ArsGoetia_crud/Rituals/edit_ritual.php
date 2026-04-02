<?php
include '../db.php';

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $name = $_POST['ritual_name'];
    $difficulty = $_POST['difficulty'];

    $sql = "UPDATE ritual 
            SET ritual_name='$name', difficulty='$difficulty'
            WHERE ritual_id=$id";

    $conn->query($sql);

    header("Location: rituals.php");
}

$sql = "SELECT * FROM ritual WHERE ritual_id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Edit Ritual</h2>

<form method="POST">
    Ritual Name:
    <input type="text" name="ritual_name" value="<?php echo $row['ritual_name']; ?>"><br>

    Difficulty:
    <input type="text" name="difficulty" value="<?php echo $row['difficulty']; ?>"><br>

    <input type="submit" name="update" value="Update Ritual">
</form>