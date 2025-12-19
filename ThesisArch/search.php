<?php
session_start();
include("config.php");

if (!isset($_POST['search'])) {
    exit;
}

$search = mysqli_real_escape_string($conn, $_POST['search']);
$year = $_POST['year'];

$sql = "
    SELECT t.title, t.year, u.first_name, u.last_name, f.file_path
    FROM thesis t
    JOIN users u ON t.author_id = u.user_id
    JOIN files f ON t.thesis_id = f.thesis_id
   WHERE t.status IN ('submitted','under_review','approved','rejected')
    AND (
        t.title LIKE '%$search%' OR
        t.keywords LIKE '%$search%' OR
        u.first_name LIKE '%$search%' OR
        u.last_name LIKE '%$search%'
    )
";

if (!empty($year)) {
    $sql .= " AND t.year = '$year'";
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p>No results found.</p>";
    exit;
}

echo "<h3>Search Results</h3>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "
    <p>
        <strong>{$row['title']}</strong> ({$row['year']})<br>
        Author: {$row['first_name']} {$row['last_name']}<br>
        <a href='{$row['file_path']}' target='_blank'>Download</a>
    </p>
    <hr>";
}
