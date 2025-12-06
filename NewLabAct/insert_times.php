<?php

$name = $_GET['name'];
$name2 = 'test';
$flag = $_GET['flag'];
include('config.php');
$tableName = $flag;
$date = date("Y-m-d");
$time = date("H:i:s");


$sql = "INSERT INTO $tableName VALUES ('$name', NOW(), NOW())";


$res = mysqli_query($conn,$sql);
header('location: index.php');


?>