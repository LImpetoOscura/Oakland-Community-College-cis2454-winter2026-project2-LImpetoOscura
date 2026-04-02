<?php
include '../db.php';

if(isset($_POST['submit'])) {
    $ritual_id = $_POST['ritual_id'];
    $demon_id = $_POST['demon_id'];
    $moon = $_POST['moon_phase'];

    $conn->query("INSERT INTO ritual_session (ritual_id, demon_id, moon_phase)
                  VALUES ($ritual_id, $demon_id, '$moon')");

    header("Location: sessions.php");
}
?>

<h2>Add Ritual Session</h2>

<form method="POST">

Ritual:
<select name="ritual_id">
<?php
$rituals = $conn->query("SELECT * FROM ritual");
while($r = $rituals->fetch_assoc()) {
    echo "<option value='{$r['ritual_id']}'>{$r['ritual_name']}</option>";
}
?>
</select>
<br>

Demon:
<select name="demon_id">
<?php
$demons = $conn->query("SELECT * FROM demon");
while($d = $demons->fetch_assoc()) {
    echo "<option value='{$d['demon_id']}'>{$d['demon_name']}</option>";
}
?>
</select>
<br>

Moon Phase:
<input type="text" name="moon_phase"><br>

<input type="submit" name="submit">
</form>