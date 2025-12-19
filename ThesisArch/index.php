<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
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
</head>
<body>

<h2>Student Dashboard</h2>

<h3>Submit Thesis</h3>
<form method="POST" action="submit.php" enctype="multipart/form-data">
    Title: <input type="text" name="title" required><br><br>
    Abstract:<br>
    <textarea name="abstract" required></textarea><br><br>
    Keywords: <input type="text" name="keywords"><br><br>
    Adviser ID: <input type="number" name="adviser_id" required><br><br>
    Year: <input type="number" name="year" required><br><br>
    Thesis File (PDF): <input type="file" name="thesis_file" accept=".pdf" required><br><br>
    <button type="submit">Submit Thesis</button>
</form>

<hr>

<h3>My Submissions</h3>
<?php
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM thesis WHERE author_id = $user_id";
$result = mysqli_query($conn, $sql );

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p><strong>{$row['title']}</strong> - Status: {$row['status']}</p>";
}
?>

<hr>

<h3>Upload Profile Picture & Signature</h3>
<form method="POST" action="uploadprofile.php" enctype="multipart/form-data">
    Profile Picture: <input type="file" name="profile_pic" accept="image/*"><br><br>
    Signature: <input type="file" name="signature" accept="image/*"><br><br>
    <button type="submit">Upload</button>
</form>

<form method="POST" action="index.php">
    <input type="submit" value="logout"name="logout">

</form>


</body>
</html>
