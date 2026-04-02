<?php include 'db.php'; ?>
<h1>ArsGoetia Ritual Registration System</h1>

<?php
$r = $conn->query("SELECT COUNT(*) as total FROM ritual")->fetch_assoc();
$s = $conn->query("SELECT COUNT(*) as total FROM summoner")->fetch_assoc();
$d = $conn->query("SELECT COUNT(*) as total FROM demon")->fetch_assoc();
$se = $conn->query("SELECT COUNT(*) as total FROM ritual_session")->fetch_assoc();
$p = $conn->query("SELECT COUNT(*) as total FROM pact")->fetch_assoc();

echo "Total Rituals: " . $r['total'] . "<br>";
echo "Total Summoners: " . $s['total'] . "<br>";
echo "Total Demons: " . $d['total'] . "<br>";
echo "Total Sessions: " . $se['total'] . "<br>";
echo "Total Pacts: " . $p['total'] . "<br>";
?>

<ul>
    <li><a href="rituals/rituals.php">Manage Rituals</a></li>
    <li><a href="summoners/summoners.php">Manage Summoners</a></li>
    <li><a href="Demons/demons.php">Manage Demon Lords</a></li>
    <li><a href="sessions/sessions.php">Manage Ritual Sessions</a></li>
    <li><a href="pacts/pacts.php">Manage Pacts</a></li>
</ul>
<style>
body {
    background-color: #111;
    color: #eee;
    font-family: Arial;
}

a {
    color: #c0392b;
    text-decoration: none;
}

table {
    background-color: #222;
    padding: 10px;
}

th {
    background-color: #333;
}
</style>