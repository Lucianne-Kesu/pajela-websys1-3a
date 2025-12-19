<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['adviser','reviewer'])) {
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
            $("#defaultList").show();
            return;
        }

        $.ajax({
            url: "search.php",
            method: "POST",
            data: { search: search, year: year },
            success: function(response){
                $("#defaultList").hide();
                $("#searchResults").html(response);
            }
        });
    });

});
</script>
</script>
</head>
<body>

<h2>Faculty Dashboard</h2>

<h3>Search Approved Theses</h3>

<hr>
<h3>Live Search Theses</h3>

<input type="text" id="search" placeholder="Type title, author, keyword">
<input type="number" id="year" placeholder="Year (optional)">

<div id="searchResults"></div>


<div id="defaultList"></div>
  <h3>Student Submissions</h3>
<?php
$sql = "
    SELECT t.thesis_id, t.title, u.first_name, u.last_name
    FROM thesis t
    JOIN users u ON t.author_id = u.user_id
    WHERE t.status = 'submitted' OR t.status = 'under_review'
";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "
    <p>
        <strong>{$row['title']}</strong> by {$row['first_name']} {$row['last_name']}
        <form method='POST' action='review_thesis.php'>
            <input type='hidden' name='thesis_id' value='{$row['thesis_id']}'>
            <textarea name='comments' placeholder='Comments'></textarea><br>
            <button name='decision' value='approved'>Approve</button>
            <button name='decision' value='rejected'>Reject</button>
        </form>
    </p><hr>";
}
?>
</div>

<hr>


<h3>Upload Profile Picture & Signature</h3>
<form method="POST" action="uploadprofile.php" enctype="multipart/form-data">
    Profile Picture: <input type="file" name="profilepic"><br><br>
    Signature: <input type="file" name="signature"><br><br>
    <button type="submit">Upload</button>
</form>
<form method="POST" action="index.php">
    <input type="submit" value="logout"name="logout">

</form>
</body>
</html>
