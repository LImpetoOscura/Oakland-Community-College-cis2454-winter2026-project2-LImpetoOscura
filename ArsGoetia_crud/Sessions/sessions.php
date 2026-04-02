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

<h2>Ritual Sessions</h2>
<a href="add_session.php">Add Session</a>
<form method="GET">
Search Session:
<input type="text" name="search">
<input type="submit" value="Search">
</form>

<table border="1">
<tr>
    <th>ID</th>
    <th>Ritual</th>
    <th>Demon</th>
    <th>Moon Phase</th>
    <th>Actions</th>
</tr>

<?php
if(isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT ritual_session.session_id,
                   ritual.ritual_name,
                   demon.demon_name,
                   ritual_session.moon_phase
            FROM ritual_session
            JOIN ritual ON ritual_session.ritual_id = ritual.ritual_id
            JOIN demon ON ritual_session.demon_id = demon.demon_id
            WHERE ritual.ritual_name LIKE '%$search%'
            OR demon.demon_name LIKE '%$search%'
            OR ritual_session.moon_phase LIKE '%$search%'";
} else {
    $sql = "SELECT ritual_session.session_id,
                   ritual.ritual_name,
                   demon.demon_name,
                   ritual_session.moon_phase
            FROM ritual_session
            JOIN ritual ON ritual_session.ritual_id = ritual.ritual_id
            JOIN demon ON ritual_session.demon_id = demon.demon_id";
}

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['session_id']}</td>
        <td>{$row['ritual_name']}</td>
        <td>{$row['demon_name']}</td>
        <td>{$row['moon_phase']}</td>
        <td>
            <a href='edit_session.php?id={$row['session_id']}'>Edit</a>
            <a href='delete_session.php?id={$row['session_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>