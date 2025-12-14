<?php
session_start();
if (empty($_SESSION['user'])){
	header("Location: login.php");
       exit();
}

    if(isset($_POST['log-out']))
        {
            session_destroy();
            header('location: login.php');

        }
include("config.php");
include("upload.php");



if (isset($_POST['save'])) {
    $enrollment_id = $_POST['enrollment_id'];
    $grade = $_POST['grade'];

    mysqli_query($conn, "
        INSERT INTO grades (enrollment_id, grade)
        VALUES ($enrollment_id, '$grade')
    ");
}
$id = $_SESSION['user']['id'];
$sql = "SELECT * FROM users WHERE id = $id";
$res = mysqli_query($conn,$sql);
$student = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
<title>Grade Encoding</title>
<style>
table {
    width: 60%;
    margin-left: 20%;
    border-collapse: collapse;
}
td {
    border: 1px solid black;
    text-align: center;
}
.header {
    width: 50%;
    margin-left: 25%;
    border: 1px solid black;
    text-align: center;
    padding: 10px;
}
</style>
</head>

<body>

<div class="header">
    <img src = "<?=$student['profile_picture']?> style='width:100px'">
    <h3><?= $student['name']; ?></h3>
    <p><?= $student['email']; ?></p>
    <h3 style="text-align:center;">Upload / Update Profile & Signature</h3>
    <img src = "<?=$student['signature']?> style='width:100px'">

<form method="POST" enctype="multipart/form-data" style="text-align:center;margin-bottom:20px;">
    <input type="file" name="profile_picture" accept="image/*" required>
    <input type="file" name="signature" accept="image/*" required>
    <button type="submit" name="upload_files">Upload</button>
</form>

</div>



<h2 style="text-align:center;">Grade Encoding</h2>

<form method="POST">
<table>
<tr>
    <td>Student</td>
    <td>Subject</td>
    <td>Grade</td>
    <td>Action</td>
</tr>

<?php
$data = mysqli_query($conn, "
    SELECT e.id AS enroll_id, u.name, s.sub_name
    FROM enrollment e
    JOIN users u ON e.user_id = u.id
    JOIN subjects s ON e.subject_id = s.id
");

while ($row = mysqli_fetch_assoc($data)) {
    echo "<tr>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['sub_name']}</td>";
    echo "
        <td>
            <input type='text' name='grade' placeholder='1 / 2 / 3 / 4 / 5'>
        </td>
        <td>
            <button name='save'>Save</button>
            <input type='hidden' name='enrollment_id' value='{$row['enroll_id']}'>
        </td>
    ";
    echo "</tr>";
}
?>
</table>
</form>
<div style="margin-left:25%; margin-right:25%;">
<form method="post">
<input type = "submit" name="log-out" value="log-out">
</form>
</div>
</body>
</html>