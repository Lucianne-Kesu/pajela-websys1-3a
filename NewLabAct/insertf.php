<?php
include ('config.php');


$feature = $_POST['feature'];
$id =  $_POST['id'];
$sql = "UPDATE users SET feature = '$feature' WHERE id = '$id'";
$res = mysqli_query($conn,$sql);

header("location: indexadmin.php");

?>