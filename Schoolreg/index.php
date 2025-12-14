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


include("upload.php"); 

$id = $_SESSION['user']['id'];
$sql = "SELECT * FROM users WHERE id = id";
$res = mysqli_query($conn,$sql);
$student = mysqli_fetch_assoc($res
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Enrollment</title>
<style>
table {
    width: 50%;
    margin-left: 25%;
    border-collapse: collapse;
}
td {
    border: 1.5px solid black;
    text-align: center;
    padding: 5px;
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

<h2 style="text-align:center;">Courses</h2>

<form method="POST">
<table>
<tr>
    <td>Code</td>
    <td>Name</td>
    <td>Credits</td>
    <td>Prerequisite</td>
    <td>Your Grade</td>
    <td>Status</td>
</tr>

<?php
$subjects = mysqli_query($conn, "SELECT * FROM subjects");

while ($sub = mysqli_fetch_assoc($subjects)) {

    $subject_id = $sub['id'];

    
    $enrolled = mysqli_num_rows(mysqli_query($conn, "
        SELECT * FROM enrollment 
        WHERE user_id = $student_id 
        AND subject_id = $subject_id
    "));

 
    $blocked = false;
    $preq_text = "None";
    $grade_text = "-";

   
    $preq = mysqli_query($conn, "
        SELECT s.id, s.sub_code
        FROM subject_prerequisite p
        JOIN subjects s ON p.prerequisite_subject_id = s.id
        WHERE p.subject_id = $subject_id
    ");

    if (mysqli_num_rows($preq) > 0) {
        $blocked = true;

        while ($p = mysqli_fetch_assoc($preq)) {
            $preq_text = $p['sub_code'];

            $grade_res = mysqli_query($conn, "
                SELECT g.grade
                FROM grades g
                JOIN enrollment e ON g.enrollment_id = e.id
                WHERE e.user_id = $student_id
                AND e.subject_id = {$p['id']}
            ");

            if (mysqli_num_rows($grade_res) > 0) {
                $g = mysqli_fetch_assoc($grade_res);
                $grade_text = $g['grade'];

                if ($g['grade'] != '5' || $g['grade'] != '4') {
                    $blocked = false;
                }
            } else {
                $grade_text = "Not Taken";
            }
        }
    }

    echo "<tr>";
    echo "<td>{$sub['sub_code']}</td>";
    echo "<td>{$sub['sub_name']}</td>";
    echo "<td>{$sub['credits']}</td>";
    echo "<td>$preq_text</td>";
    echo "<td>$grade_text</td>";
    echo "<td>";

    if ($enrolled) {
        echo "Enrolled";
    } elseif ($blocked) {
        echo "Not Available";
    } else {
        echo "
            <button name='enroll'>Enroll</button>
            <input type='hidden' name='subject_id' value='$subject_id'>
        ";
    }

    echo "</td></tr>";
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