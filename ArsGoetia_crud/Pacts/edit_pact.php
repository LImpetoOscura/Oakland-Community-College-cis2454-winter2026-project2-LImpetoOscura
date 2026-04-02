<?php
include '../db.php';

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $name = $_POST['pact_name'];
    $difficulty = $_POST['difficulty'];

    $sql = "UPDATE pact 
            SET pact_name='$name', difficulty='$difficulty'
            WHERE pact_id=$id";

    $conn->query($sql);

    header("Location: pacts.php");
}

$sql = "SELECT * FROM pact WHERE pact_id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Edit Pact</h2>

<form method="POST">
    Pact Name:
Summoner:
<select name="summoner_id">
<?php
$s = $conn->query("SELECT * FROM summoner");
while($row = $s->fetch_assoc()) {
    echo "<option value='{$row['summoner_id']}'>
            {$row['first_name']} {$row['last_name']}
          </option>";
}
?>
</select>
<br>

Session:
<select name="session_id">
<?php
$sess = $conn->query("SELECT * FROM ritual_session");
while($row = $sess->fetch_assoc()) {
    echo "<option value='{$row['session_id']}'>
            Session {$row['session_id']}
          </option>";
}
?>
</select>
<br>

    <input type="submit" name="update" value="Update Pact">
</form>