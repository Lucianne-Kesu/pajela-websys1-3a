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
.div1 {
    padding-top: 10px;
    width: 50%;
    border: 1px solid black;
    margin-left: 25%;
    margin-right: 25%;
    justify-content: center;
    align-items: center;
    padding-bottom: 1px;
}

.table {
    border-collapse: collapse;
    margin-top: 10px;
    width: 50.1%;
    margin-left: 25%;
    margin-right: 25%;
    text-align: center;
    font-size: 20px;
    
    border: 1.5px solid black;
}
td {border: 1.5px solid black;}


</style>
<body>
    

<?php

    include('config.php');
    $userId = $_SESSION['user']['id'];
    $sql = "SELECT * FROM users WHERE id = '$userId'";

    $image = base64_encode($_SESSION['user']['image']);
    $imagesrc = "data:image/jpeg;base64," . $image;

    $res = mysqli_query($conn,$sql);

?>

<div class="div1">

<img src = "<?php echo $imagesrc ?>" style="width:15%; margin-left: 42%;border: 2px solid black ">



<?php
 if(mysqli_num_rows($res) > 0)
         {
            while($row = mysqli_fetch_assoc($res))
                {
                    $name = $row['name'];

                   echo "<p style='text-align:center'>".$row['name']."</p>" ;
                   echo "<p style='text-align:center'>".$row['email']."</p>";
                }
            }
            ?>
</div>

 <?php
          
            $year = date("Y");
            $month = date("F");
          
?>
<table class="table" >
    <tr>
    <td><?=$month?></td>
    <td><?=$year?></td>
    </tr>
</table> 


<table class="table" >
    <tr>
    <td>Day</td>

    <?php

        $current_date = date("Y-m-d");
        $sql_in_check = "SELECT * FROM time_in WHERE name='$name' AND date='$current_date'";
        $res_in_check = mysqli_query($conn, $sql_in_check);
        $time_in_exists = mysqli_num_rows($res_in_check) > 0;

        $sql_out_check = "SELECT * FROM time_out WHERE name='$name' AND date='$current_date'";
        $res_out_check = mysqli_query($conn, $sql_out_check);
        $time_out_exists = mysqli_num_rows($res_out_check) > 0;
?>

<td>
    <?php if (!$time_in_exists): ?>
        <a href="insert_times.php?name=<?=$name?>&flag=time_in">Time-in</a>
    <?php else: ?>
        <span style="color:gray">Time-in</span>
    <?php endif; ?>
</td>

<td>
    <?php if (!$time_out_exists): ?>
        <a href="insert_times.php?name=<?=$name?>&flag=time_out">Time-out</a>
    <?php else: ?>
        <span style="color:gray">Time-out</span>
    <?php endif; ?>
</td>
    </tr> 
<tbody>


            <?php
            $day = date("j");
            $year = date("Y");
$month = date("m");
$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
          
              for($i = 1;$i<=$days_in_month;$i++)
                {
                    $current_date = date("Y-m-") . str_pad($i, 2, "0", STR_PAD_LEFT);
                     $sql_in = "SELECT time FROM time_in WHERE name='$name' AND date='$current_date'";
                     $res_in = mysqli_query($conn, $sql_in);
                     $time_in = mysqli_num_rows($res_in) > 0 ? mysqli_fetch_assoc($res_in)['time'] : "";
                     $clean_time_in = strtok($time_in, '.');   // takes text before '.'

  
                     $sql_out = "SELECT time FROM time_out WHERE name='$name' AND date='$current_date'";
                     $res_out = mysqli_query($conn, $sql_out);
                     $time_out = mysqli_num_rows($res_out) > 0 ? mysqli_fetch_assoc($res_out)['time'] : "";
                     $clean_time_out = strtok($time_out, '.');   // takes text before '.'
                    echo "<tr>";
                    echo "<td>".$i."</td>";
                    echo "<td>".$clean_time_in."</td>";
                    echo "<td>".$clean_time_out."</td>";
                    echo"</tr>";
                }
            ?>
</tbody>

</table>
<br>

<div style="display:flex;margin-right: 25%;margin-left:25%">
<div style="margin-right: 58%;">
<form action="delete.php" method="post">
<input type="number" name="id" hidden>
<input type="submit" value="Delete Account">
</form>
</div>

<div style="margin-left:25%; margin-right:25%;">
<form method="post">
<input type = "submit" name="log-out" value="log-out">
</form>
</div>
</div>


</body>
</html>