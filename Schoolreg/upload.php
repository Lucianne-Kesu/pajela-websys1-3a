<?php
include("config.php");

$student_id = 1; 


if (isset($_POST['upload_files'])) {

    $profile_path = "";
    $signature_path = "";

    
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $profile_name = $_FILES['profile_picture']['name'];
        $profile_tmp = $_FILES['profile_picture']['tmp_name'];
        $profile_path = "images/" . $profile_name;
        move_uploaded_file($profile_tmp, $profile_path);
    }

    
    if (isset($_FILES['signature']) && $_FILES['signature']['error'] == 0) {
        $sig_name = $_FILES['signature']['name'];
        $sig_tmp = $_FILES['signature']['tmp_name'];
        $signature_path = "images/" . $sig_name;
        move_uploaded_file($sig_tmp, $signature_path);
    }

    
    $update_sql = "UPDATE users SET 
                    profile_picture = '$profile_path',
                    signature = '$signature_path'
                   WHERE id = $student_id";
    mysqli_query($conn, $update_sql);
}


if (isset($_POST['enroll'])) {
    $subject_id = $_POST['subject_id'];

    mysqli_query($conn, "
        INSERT INTO enrollment (user_id, subject_id, date_enrolled)
        VALUES ($student_id, $subject_id, CURDATE())
    ");
}
?>