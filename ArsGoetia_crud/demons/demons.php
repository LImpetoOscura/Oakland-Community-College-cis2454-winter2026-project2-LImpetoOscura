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

<h2>Demon Lords</h2>
<a href="add_demon.php">Add Demon</a>
<form method="GET">
Search Demon:
<input type="text" name="search">
<input type="submit" value="Search">
</form>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Title</th>
    <th>Legions</th>
    <th>Actions</th>
</tr>

<?php
if(isset($_GET['search'])) {
    $search = $_GET['search'];
    $result = $conn->query("SELECT * FROM demon 
                            WHERE demon_name LIKE '%$search%'");
} else {
    $result = $conn->query("SELECT * FROM demon");
}
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['demon_id']}</td>
        <td>{$row['demon_name']}</td>
        <td>{$row['title']}</td>
        <td>{$row['legions']}</td>
        <td>
            <a href='edit_demon.php?id={$row['demon_id']}'>Edit</a>
            <a href='delete_demon.php?id={$row['demon_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>