 <?php 
// include('config.php');

// $name = $_POST['name'];
// $email = $_POST['email'];
// $pwd = $_POST['pwd'];
// $usertype = "user";


// $sql = "INSERT INTO users VALUES(NULL, '$name', '$email', MD5('$pwd'), NOW(), '$$usertype')";
// $res = mysqli_query($conn,$sql);

// header("location: index.php");

?> 

<?php 
include('config.php');


    
   
    $name = $_POST['name'];
    $email = $_POST['email']; 
    $pwd = $_POST['password'];
    $usertype = $_POST['type'];
    $feature = NULL;

    
    $target_dir = "images/";
    $original_name = basename($_FILES["imageToUpload"]["name"]);
    $target_file = $target_dir . $original_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    
    $allowed = ["jpg", "jpeg", "png", "gif"];
    if(!in_array($imageFileType, $allowed)){
        die("Invalid image format.");
    }

    
    $counter = 1;
    while(file_exists($target_file)){
        $target_file = $target_dir . pathinfo($original_name, PATHINFO_FILENAME) . 
                       "_" . $counter . "." . $imageFileType;
        $counter++;
    }

    
    if(!move_uploaded_file($_FILES["imageToUpload"]["tmp_name"], $target_file)){
        die("Error uploading image.");
    }

   
    $image = addslashes(file_get_contents($target_file));

     
    $sql = "INSERT INTO users VALUES (NULL, '$name','$email' , MD5('$pwd'), '$feature', NOW(), '$usertype', '$image')";

    mysqli_query($conn, $sql);
        header("Location: login.php");
    
   

?>