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

<h2>Rituals</h2>
<a href="add_ritual.php">Add Ritual</a>
<form method="GET">
Search Ritual:
<input type="text" name="search">
<input type="submit" value="Search">
</form>

<table border="1">
<tr>
    <th>ID</th>
    <th>Ritual Name</th>
    <th>Difficulty</th>
    <th>Actions</th>
</tr>

<?php
if(isset($_GET['search'])) {
    $search = $_GET['search'];
    $result = $conn->query("SELECT * FROM ritual
        WHERE ritual_name LIKE '%$search%'
        OR description LIKE '%$search%'");
} else {
    $result = $conn->query("SELECT * FROM ritual");
}

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['ritual_id']}</td>
        <td>{$row['ritual_name']}</td>
        <td>{$row['difficulty']}</td>
        <td>
            <a href='edit_ritual.php?id={$row['ritual_id']}'>Edit</a>
            <a href='delete_ritual.php?id={$row['ritual_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>