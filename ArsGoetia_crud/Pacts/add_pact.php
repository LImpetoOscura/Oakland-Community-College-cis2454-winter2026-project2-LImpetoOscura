<?php
include '../db.php';

if(isset($_POST['submit'])) {
    $summoner_id = $_POST['summoner_id'];
    $session_id = $_POST['session_id'];
    $result = $_POST['result'];

    $conn->query("INSERT INTO pact (summoner_id, session_id, result)
                  VALUES ($summoner_id, $session_id, '$result')");

    header("Location: pacts.php");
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

<h2>Add Pact</h2>

<form method="POST">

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

Result:
<input type="text" name="result"><br>

<input type="submit" name="submit">
</form>