<?php
include('config.php');

$email = $_POST['email'];
$pwd = $_POST['password'];
$password = "password";
$type = $_POST['type'];
$sql = "SELECT * from users  where email='$email' and $password =MD5('$pwd') and user_type = '$type'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0) {
	$row = mysqli_fetch_assoc($result);
	
	session_start();
	$_SESSION['user'] = $row;
    if($row['user_type'] == 'faculty'){
	header("Location: index.php");}
    else {header("Location: indexadmin.php");}
}
else
     {header("location: login.php");}
?>