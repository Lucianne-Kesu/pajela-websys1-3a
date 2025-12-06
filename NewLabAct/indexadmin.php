<?php
session_start();
if (empty($_SESSION)){
	header("Location: login.php");
}

 if(isset($_POST['log-out']))
        {
            session_destroy();
            header('location: login.php');

        }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>


<style>
.tablestyle {
    border: 1px solid black;
    border-collapse: collapse;
    width: 60%;
    text-align: center;
}

td{

    border: 1px solid black;
}

</style>
<body>
<br>
<table>

<form method="post">
<input type="text" name="search" value = "<?php
if(isset($_POST['search'])) { echo $_POST['search'];}
?>
">
<input type="submit" name="Search" value="Search">
</form>

</table>
<?php
include ('config.php');
$sort = "";
$value = "id";

if(isset($_GET['sort']))
     {
        $sort = $_GET['sort'];
     };
if(isset($_GET['value'])) 
    {
        $value = $_GET['value'];
    }

if(isset($_POST['Search'])) 
    {
        $Search = $_POST['search'];
        $name = "name";
        $password = "password";
         $sql = "SELECT * FROM users WHERE email like '%$Search%' OR $password like '%$Search%' OR id like '%$Search' OR feature like '%$Search%' OR $name like '%$Search%' OR date_created like '%$Search%' ORDER BY $value $sort";
          
    }
    else 
        {
            $sql = "SELECT * FROM users ORDER BY $value $sort";
        }

?>


<br>
    <table class="tablestyle">
        <tr>
            <td>id <a href="indexadmin.php?sort=ASC&value=id">asc</a> | <a href="indexadmin.php?sort=DESC&value=id">desc</a> </td>
            <td>user <a href="indexadmin.php?sort=ASC&value=name">asc</a> | <a href="indexadmin.php?sort=DESC&value=name">desc</a></td>
            <td>email <a href="indexadmin.php?sort=ASC&value=email">asc</a> | <a href="indexadmin.php?sort=DESC&value=email">desc</a></td>
            <td>password <a href="indexadmin.php?sort=ASC&value=pwd">asc</a> | <a href="indexadmin.php?sort=DESC&value=pw'">desc</a></td>
            <td>feature<a href="indexadmin.php?sort=ASC&value=feature">asc</a> | <a href="indexadmin.php?sort=DESC&value=feature'">desc</a></td>
            <td>date created <a href="indexadmin.php?sort=ASC&value=date_created">asc</a> | <a href="indexadmin.php?sort=DESC&value=date_created">desc</a></td>
            <td colspan="3">actions</td>
        </tr>
<?php

    
    $res = mysqli_query($conn,$sql);

    if(mysqli_num_rows($res) > 0) 
        {
            while($row = mysqli_fetch_assoc($res))
                 {
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                     echo "<td>".$row['name']."</td>";
                      echo "<td>".$row['email']."</td>";
                       echo "<td>".$row['password']."</td>";
                        echo "<td>".$row['feature']."</td>";
                        echo "<td>".$row['date_created']."</td>";
                         if(empty($row['feature']))
                            {
                                echo "<td><a href='insertfeature.php?id=".$row['id']."'>add feature</a></td>";
                            }
                            else {echo "<td><span style='color:gray'>add feature</span></td>";}
                
                          echo "<td><a href='delete.php?id=".$row['id']."'>delete user</a></td>";
                          if(empty($row['feature']))
                            { 
                                echo "<td><span style='color:gray'>delete feature</span></td>";
                               }
                          else 
                            {
                                 echo "<td><a href='deletefeature.php?id=".$row['id']."'>delete feature</a></td>";
                             
                            }
                           
                 }
        }
        
?>

    </table>
    <br>
    <div style="margin-left:25%; margin-right:25%;">
<form method="post">
<input type = "submit" name="log-out" value="log-out">
</form>
</div>
</body>
</html>