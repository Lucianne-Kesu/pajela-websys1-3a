<?php
session_start();
include("config.php");

$user_id = $_SESSION['user_id'];

$title = mysqli_real_escape_string($conn, $_POST['title']);
$abstract = mysqli_real_escape_string($conn, $_POST['abstract']);
$keywords = mysqli_real_escape_string($conn, $_POST['keywords']);
$adviser_id = (int)$_POST['adviser_id'];
$year = (int)$_POST['year'];

$file = $_FILES['thesis_file'];
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);

if ($ext != 'pdf') {
    die("Only PDF files allowed");
}

$filename = time() . "_" . $file['name'];
$path = "../uploads/theses/" . $filename;

move_uploaded_file($file['tmp_name'], $path);

$sql = "
    INSERT INTO thesis (title, abstract, keywords, author_id, adviser_id, year)
    VALUES ('$title', '$abstract', '$keywords', $user_id, $adviser_id, $year)
";
$result =  mysqli_query($conn, $sql);

$thesis_id = mysqli_insert_id($conn);

$sql = "
    INSERT INTO files (thesis_id, file_name, file_path, file_type, file_size)
    VALUES ($thesis_id, '$filename', '$path', 'application/pdf', {$file['size']})
";
$result = mysqli_query($conn, $sql);

$sql = "
    INSERT INTO activity_logs (user_id, activity)
    VALUES ($user_id, 'Submitted thesis')
";
$result =  mysqli_query($conn, $sql);

header("Location: index.php");
