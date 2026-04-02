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
<h2>Summoners</h2>
<a href="add_summoner.php">Add Summoner</a>
<form method="GET">
Search Summoner:
<input type="text" name="search">
<input type="submit" value="Search">
</form>
<table border="1">
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Rank</th>
    <th>Actions</th>
</tr>


<?php
if(isset($_GET['search'])) {
    $search = $_GET['search'];
    $result = $conn->query("SELECT * FROM summoner
        WHERE first_name LIKE '%$search%'
        OR last_name LIKE '%$search%'
        OR rank LIKE '%$search%'");
} else {
    $result = $conn->query("SELECT * FROM summoner");
}
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['summoner_id']}</td>
        <td>{$row['first_name']}</td>
        <td>{$row['last_name']}</td>
        <td>{$row['rank']}</td>
        <td>
            <a href='edit_summoner.php?id={$row['summoner_id']}'>Edit</a>
            <a href='delete_summoner.php?id={$row['summoner_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>