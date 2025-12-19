<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
if(isset($_POST['logout'])) 
    {
        session_destroy();
        header("location: login.php");
    }
?>

<!DOCTYPE html>
<html>
<head>
     <script src = "jquery.min.js"></script>
 <script>
$(document).ready(function(){

    $("#search, #year").on("keyup change", function(){

        let search = $("#search").val().trim();
        let year = $("#year").val().trim();

        if (search === "" && year === "") {
            $("#searchResults").html("");
            
            return;
        }

        $.ajax({
            url: "search.php",
            method: "POST",
            data: { search: search, year: year },
            success: function(response){
                $("#searchResults").html(response);
            }
        });
    });

});
</script>
</script>
</head>
<body>

<h2>Admin Dashboard</h2>
<h3>Live Search Theses</h3>

<input type="text" id="search" placeholder="Type title, author, keyword">
<input type="number" id="year" placeholder="Year (optional)">

<div id="searchResults"></div>


<!-- MANAGE USERS -->
<h3>Users</h3>
<?php
$sql = "SELECT user_id, first_name, last_name, role FROM users";
$result = mysqli_query($conn, $sql );
while ($row = mysqli_fetch_assoc($result)) {
    echo "<p>{$row['first_name']} {$row['last_name']} ({$row['role']})</p>";
}
?>

<hr>

<!-- MANAGE DEPARTMENTS -->
<h3>Add Department</h3>
<form method="POST" action="add_department.php">
    <input type="text" name="department_name" required>
    <button type="submit">Add</button>
</form>

<hr>

<!-- MANAGE PROGRAMS -->
<h3>Add Program</h3>
<form method="POST" action="add_program.php">
    Program Name: <input type="text" name="program_name" required>
    Department ID: <input type="number" name="department_id" required>
    <button type="submit">Add</button>
</form>

<hr>

<!-- VIEW LOGS -->
<h3>Activity Logs</h3>
<?php
$sql = "SELECT * FROM activity_logs ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql );
while ($row = mysqli_fetch_assoc($result)) {
    echo "<p>User {$row['user_id']} - {$row['activity']} ({$row['created_at']})</p>";
}
?>
<form method="POST" action="index.php">
    <input type="submit" value="logout"name="logout">

</form>

</body>
</html>
