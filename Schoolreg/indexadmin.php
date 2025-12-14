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


if (isset($_POST['register_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); 
    $user_type_id = $_POST['user_type']; 
    $sql = "INSERT INTO users (name, email, password, user_type, date_created) VALUES ('$name', '$email', '$password', '$user_type_id', NOW())";
    mysqli_query($conn, $sql );

    echo "<p style='color:green;text-align:center;'>User registered successfully.</p>";
}


if (isset($_POST['delete_enrollment'])) {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $sql = "DELETE FROM enrollment WHERE user_id = $student_id AND subject_id = $subject_id";
    mysqli_query($conn,$sql );
}
$id = $_SESSION['user']['id'];
$sql = "SELECT * FROM users WHERE id = $id";
$res = mysqli_query($conn,$sql);
$student = mysqli_fetch_assoc($res
);
$student_id = $student['id']; 
?>

<!DOCTYPE html>
<html>
<head>
<title>Administrator</title>
<style>
table {
    width: 80%;
    margin-left: 10%;
    border-collapse: collapse;
}
td {
    border: 1px solid black;
    text-align: center;
    padding: 5px;
}
form {
    width: 50%;
    margin-left: 25%;
    margin-bottom: 20px;
    text-align: center;
}
button {
    padding: 5px 10px;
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



<h2 style="text-align:center;">Register New User</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <select name="user_type" required>
        <option value="">Select User Type</option>
        <option value="1">Student</option>
        <option value="2">Faculty</option>
        <option value="3">Administrator</option>
    </select><br><br>
    <button type="submit" name="register_user">Register User</button>
</form>

<hr>

<h2 style="text-align:center;">Student Enrollments</h2>

<form method="POST">
<table>
<tr>
    <td>Student</td>
    <td>Subject</td>
    <td>Action</td>
</tr>

<?php

$students = mysqli_query($conn,"SELECT * FROM users WHERE user_type_id=1");


$subjects_result = mysqli_query($conn, "SELECT * FROM subjects");
$subjects = [];
while ($sub = mysqli_fetch_assoc($subjects_result)) {
    $subjects[] = $sub;
}


while ($stu = mysqli_fetch_assoc($students)) {
    foreach ($subjects as $sub) {

        
        $enrolled_check = mysqli_query($conn, "
            SELECT * FROM enrollment 
            WHERE user_id = {$stu['id']} AND subject_id = {$sub['id']}
        ");

        if(mysqli_num_rows($enrolled_check) > 0) { 
            echo "<tr>";
            echo "<td>{$stu['name']}</td>";
            echo "<td>{$sub['sub_name']}</td>";
            echo "
                <td>
                    <form method='POST' style='margin:0;'>
                        <input type='hidden' name='student_id' value='{$stu['id']}'>
                        <input type='hidden' name='subject_id' value='{$sub['id']}'>
                        <button type='submit' name='delete_enrollment'>Delete Enrollment</button>
                    </form>
                </td>
            ";
            echo "</tr>";
        }
    }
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