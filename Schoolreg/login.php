 <?php
 session_start();

if(isset($_POST['log-in'])){
include('config.php');
$email = $_POST['email'];
$sql = "SELECT * FROM users where email = '$email'";
$res = mysqli_query($conn,$sql);
if(mysqli_num_rows($res) > 0){
$row = mysqli_fetch_assoc($res);
    
        if($_POST['email'] == $row['email'] &&  $_POST['pwd'] == $row['password'])
            {
                if($row['user_type_id'] == 1)
                    {
                       
                        $_SESSION['user'] = $row;
                        header('location:index.php');
                     
                           exit();
                    }
                     if($row['user_type_id'] == 2)
                    {
                        $_SESSION['user'] = $row;
                        header('location:indexfaculty.php');
                        
                           exit();
                    }
                     if($row['user_type_id'] == 3)
                    {
                    
                        $_SESSION['user'] = $row;
                        header('location:indexadmin.php');
                       
                        exit();
                    }
            }
        }
    }
         
    


?>
<form method="post" action="login.php">
<label>Email</label>
<input type="text" name="email">
<label>passowrd</label>
<input type="text" name="pwd">
<input type="submit" name="log-in" value="log-in">
</form>
