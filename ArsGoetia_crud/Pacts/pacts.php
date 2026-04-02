<?php include '../db.php'; ?>

<div>
    <a href="../index.php">Home</a> |
    <a href="../rituals/rituals.php">Rituals</a> |
    <a href="../summoners/summoners.php">Summoners</a> |
    <a href="../demons/demons.php">Demons</a> |
    <a href="../sessions/sessions.php">Sessions</a> |
    <a href="../pacts/pacts.php">Pacts</a>
</div>
<hr>

<h2>Pacts</h2>
<a href="add_pact.php">Add Pact</a>

<form method="GET">
Search Pact:
<input type="text" name="search">
<input type="submit" value="Search">
</form>

<table border="1">
<tr>
    <th>ID</th>
    <th>Summoner</th>
    <th>Ritual</th>
    <th>Demon</th>
    <th>Result</th>
    <th>Actions</th>
</tr>

<?php
if(isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT pact.pact_id,
                   summoner.first_name,
                   summoner.last_name,
                   ritual.ritual_name,
                   demon.demon_name,
                   pact.result
            FROM pact
            JOIN summoner ON pact.summoner_id = summoner.summoner_id
            JOIN ritual_session ON pact.session_id = ritual_session.session_id
            JOIN ritual ON ritual_session.ritual_id = ritual.ritual_id
            JOIN demon ON ritual_session.demon_id = demon.demon_id
            WHERE summoner.first_name LIKE '%$search%'
            OR summoner.last_name LIKE '%$search%'
            OR ritual.ritual_name LIKE '%$search%'
            OR demon.demon_name LIKE '%$search%'
            OR pact.result LIKE '%$search%'";
} else {
    $sql = "SELECT pact.pact_id,
                   summoner.first_name,
                   summoner.last_name,
                   ritual.ritual_name,
                   demon.demon_name,
                   pact.result
            FROM pact
            JOIN summoner ON pact.summoner_id = summoner.summoner_id
            JOIN ritual_session ON pact.session_id = ritual_session.session_id
            JOIN ritual ON ritual_session.ritual_id = ritual.ritual_id
            JOIN demon ON ritual_session.demon_id = demon.demon_id";
}

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['pact_id']}</td>
        <td>{$row['first_name']} {$row['last_name']}</td>
        <td>{$row['ritual_name']}</td>
        <td>{$row['demon_name']}</td>
        <td>{$row['result']}</td>
        <td>
            <a href='edit_pact.php?id={$row['pact_id']}'>Edit</a>
            <a href='delete_pact.php?id={$row['pact_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>