<?php
session_start();
include("config.php");

$reviewer_id = $_SESSION['user_id'];
$thesis_id = (int)$_POST['thesis_id'];
$decision = $_POST['decision'];
$comments = mysqli_real_escape_string($conn, $_POST['comments']);

mysqli_query($conn, "
    INSERT INTO approvals (thesis_id, reviewer_id, decision, comments)
    VALUES ($thesis_id, $reviewer_id, '$decision', '$comments')
");

$status = ($decision == 'approved') ? 'approved' : 'rejected';

mysqli_query($conn, "
    UPDATE thesis SET status='$status' WHERE thesis_id=$thesis_id
");

mysqli_query($conn, "
    INSERT INTO review_logs (thesis_id, reviewer_id, action, remarks)
    VALUES ($thesis_id, $reviewer_id, '$decision', '$comments')
");

mysqli_query($conn, "
    INSERT INTO activity_logs (user_id, activity)
    VALUES ($reviewer_id, 'Reviewed thesis ID $thesis_id')
");

header("Location: index_faculty.php");
