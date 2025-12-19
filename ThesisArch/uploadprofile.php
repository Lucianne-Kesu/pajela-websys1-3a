<?php
session_start();
include("config.php");

$user_id = $_SESSION['user_id'];

if (!empty($_FILES['profile_pic']['name'])) {
    $pic = time().'_'.$_FILES['profilepic']['name'];
    move_uploaded_file($_FILES['profilepic']['tmpname'], "uploads/profiles/$pic");
    mysqli_query($conn, "UPDATE users SET profile_picture='$pic' WHERE user_id=$user_id");
}

if (!empty($_FILES['signature']['name'])) {
    $sig = time().'_'.$_FILES['signature']['name'];
    move_uploaded_file($_FILES['signature']['tmp_name'], "uploads/signatures/$sig");
    mysqli_query($conn, "UPDATE users SET signature='$sig' WHERE user_id=$user_id");
}

$sql = "
    INSERT INTO activity_logs (user_id, activity)
    VALUES ($user_id, 'Updated profile/signature')
";
$result = mysqli_query($conn, $sql);

header("Location: " . $_SERVER['HTTP_REFERER']);
