<?php

include('config.php');

$id = $_GET['id'];

$sql = "UPDATE users SET feature = NULL WHERE id = $id";
$res = mysqli_query($conn,$sql);

header("location: indexadmin.php");
?>