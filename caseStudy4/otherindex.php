
<style>
.parentdiv 
{
    margin-left:25%;
    margin-right: 25%;
    margin-top: 2%;
    width: 1000px;
    border: 1.5px solid black;
    padding: 5px;
    display: block;

}
.div1 
{
  width: 100%;
    display: flex;
    text-align: center;
    align-items: center;
   
}

.div1Insidediv1 
{
    margin-left: 35% ;
  font-size:  32px;
  font-weight: bold;
 
  display: inline;
  white-space: nowrap;

}
.div1Insidediv1 h1 {
    margin: 0;
    display: inline;
}
.div2Insidediv1 
{
    margin-left: 27%;
   margin-top: 20px;
    border: 1px solid black;
    box-sizing: border-box
}
img {
    width: 120px;
    height: 120px;
}
.divheaderblack 
{
    margin: 1%;
    background-color: black;
    color: white;
    border-radius: 5px;
}
.divheaderblack h2
{
    padding-left: 15px ;    
}
.divforcontent 
{
    margin-right: 1%;
    margin-left: 1%;
    margin-top: 2px;
    border: 2px solid black;
    border-radius: 3px;
    display: block;
}
.divrow 
{
    
 margin-top: 2px;
 margin-left: 2px;
 margin-right: 2px;
    
}
.divrow p
{
    font-size:larger;
    padding: 1%;
}
.line 
{
    display: inline-block;
    min-width: 400px;
    border-bottom: 1px solid black;
    margin-left: 5px;
    
}
.smallline 
{
     display: inline-block;
    min-width: 200px;
    border-bottom: 1px solid black;
}
.whitespace 
{
    margin-left: 100px;
}
.divlast 
{
   display: flex;
    margin-top:2px;

}
.divempty 
{
    text-align: center;
    align-items: center;
    width: 50%;
    
}
.divforcontent2
{
    margin-right: 1%;
    margin-left: 1%;
    margin-top: 2px;
    border: 2px solid black;
    border-radius: 3px;
    display: block;
    width: 50%;
    padding-left: 5px;
}
</style>

<?php
if(isset($_POST['name']) && isset($_POST['pos']) && isset($_POST['cp1']) && isset($_POST['email']) && isset($_POST['gender']) && isset($_POST['cityAdd']) && isset($_POST['provinceAdd']) && isset($_POST['dob']) && isset($_POST['pob']) && isset($_POST['status']) && isset($_POST['citizenship']) && isset($_POST['height']) && isset($_POST['weight']) && isset($_POST['religion']) &&  isset($_POST['fatherName']) && isset($_POST['motherName']) && isset($_POST['fatherOcc']) && isset($_POST['motherOcc']) && isset($_POST['language']) && isset($_POST['emergencyPerson']) && isset($_POST['emergencyPersonNum']) && isset($_FILES["myfile"]) && isset($_POST["tel"]) && isset($_POST["date1"]) && isset($_POST["elem"]) && isset($_POST["elemyear"]) && isset($_POST["hs"]) && isset($_POST["hsyear"]) && isset($_POST["college"]) && isset($_POST["collegeyear"]) && isset($_POST["degree"]) && isset($_POST["skills"]) && isset($_POST["certnum"])  && isset($_POST["issue"]) && isset($_POST["issuedate"]) && isset($_POST["sss"]) && isset($_POST["tin"]) && isset($_POST["nbi"]) && isset($_POST["passport"]) ) 
    {

        $elem = $_POST["elem"];
        $elemyear = $_POST["elemyear"];
        $hs = $_POST["hs"];
        $hsyear = $_POST["hsyear"];
        $college = $_POST["college"];
        $collegeyear = $_POST["collegeyear"];
        $compname = $_POST["compname"];
        $position = $_POST["position"];
        $degree = $_POST["degree"];
        $skills = $_POST["skills"];
        $from = $_POST["from"];
        $to = $_POST["to"];
         $compname2 = $_POST["compname2"] ?? "";
        $position2 = $_POST["position2"] ?? "";
        $from2 = $_POST["from2"] ?? "";
        $to2 = $_POST["to2"] ?? "";
        $charname = $_POST["charname"];
        $charcompname = $_POST["charcompname"];
        $charpos = $_POST["charpos"];
        $charcp = $_POST["charcp"];
          $charname2 = $_POST["charname2"] ?? "";
        $charcompname2 = $_POST["charcompname2"] ?? "";
        $charpos2 = $_POST["charpos2"] ?? "";
        $charcp2 = $_POST["charcp2"] ?? "";
        $certnum = $_POST["certnum"];
        $issue = $_POST["issue"];
        $issuedate = $_POST["issuedate"];
        $sss = $_POST["sss"];
        $tin = $_POST["tin"];
        $nbi = $_POST["nbi"];
        $passport = $_POST["passport"];
        $pos = $_POST['pos'];
        $name = $_POST['name'];
         $tel = $_POST["tel"];
         $date1 = $_POST["date1"];
        $cp = $_POST['cp1'];
         $cp2 = $_POST['cp2'] ?? "";
        $email = $_POST['email'];
        $gender = $_POST['gender'];
        $cityAdd = $_POST['cityAdd'];
        $provinceAdd = $_POST['provinceAdd'];
        $dob = $_POST['dob'];
        $pob = $_POST['pob'];
        $status = $_POST['status'];
        $citizenship = $_POST['citizenship'];    
        $height = $_POST['height'];
        $weight = $_POST['weight'];
        $religion = $_POST['religion'];
        $spouse = $_POST['spouse'] ?? "";
        $occupation = $_POST['occupation'] ?? "";
        $child1 = $_POST['child1'] ?? "";
        $child2 = $_POST['child2'] ?? "";
        $child3 = $_POST['child3'] ?? "";
        $child1dob = $_POST['child1dob'] ?? '';
        $child2dob = $_POST['child2dob'] ?? '';
        $child3dob = $_POST['child3dob'] ?? '';
        $fatherName = $_POST['fatherName'];
        $motherName = $_POST['motherName'];
        $motherOcc = $_POST['motherOcc'];
        $fatherOcc = $_POST['fatherOcc'];
        $language = $_POST['language'];
        $emergencyPerson = $_POST['emergencyPerson'];
        // $emergencyPersonAdd = $_POST['emergencyPersonAdd'];
        $emergencyPersonNum = $_POST['emergencyPersonNum'];

        $target_dir = "uploads/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
    $file_name = basename($_FILES["myfile"]["name"]);
        $target = $target_dir . $file_name;
        $uploadflag = 1;

        $fileType = strtolower(pathinfo($target,PATHINFO_EXTENSION));

        $newFileName = uniqid("file_", true) . "." . $fileType;
        $target = $target_dir.$newFileName; 

        if(file_exists($target)) 
            {
               echo "File already exists";
                $uploadflag =0;
            }
            $allowed_types = ["jpg", "png", "jpeg", "pdf", "gif"];
            if(!in_array($fileType, $allowed_types)) 
                {
                    echo "only PNG, GIF, PDF, JPG, JPEG are allowed.<br>";
                    $uploadflag = 0;
                }
            if($_FILES["myfile"]["size"] > 2 * 1024 * 1024) 
                {
                    echo "File Too Large";
                    $uploadflag =0; 
                }
              if($uploadflag == 0)  
                {
                    echo "File not uploaded xd";
                }
                else 
                    {
                        if(move_uploaded_file($_FILES["myfile"]["tmp_name"],$target)) 
                            {
                                // echo "The File". htmlspecialchars($file_name). "has been uploaded successfully. <br>";
                            }
                    }
                   
    echo "<div class = 'parentdiv'>";
        echo "<div class='div1'>";
            echo "<div class='div1Insidediv1'>";
                echo "<h1>Bio-Data</h1>";
            echo "</div>";
              echo "<div class='div2Insidediv1'>";
                    echo "<img src='" . $target . "'>";  
                  echo "</div>";
        echo "</div>";
        
        echo "<div class = 'divheaderblack'>";
                    echo "<h2> Personal Data </h2>";
          echo "</div>";
          echo "<div class = 'divforcontent'>";
            echo "<div class = 'divrow'>";
                   echo "<p>Position Desired<span style='margin-left:30px'></span>: <span class = 'line'>". $pos  ."</span> Date<span class='whitespace'>:</span><span class='smallline' style='min-width:225;'>".$dob."</span></p>";
                    echo "<p>Name<span style='margin-left:112px;'></span>: <span class = 'line'>". $name  ."</span> Gender<span style='margin-left:77px;'>:</span><span class='smallline' style='min-width:225;'>".$gender."</span></p>";
                     echo "<p>City Address<span style='margin-left:57px;'></span>: <span class = 'line' style = 'min-width:775px'>" . $cityAdd."</p>";
                      echo "<p>Province Address<span style='margin-left:22px;'></span>: <span class = 'line' style = 'min-width:770px'>" . $provinceAdd."</p>";
                    echo "<p>Telephone<span style='margin-left:77px'></span>: <span class = 'line'>". $tel  ."</span>Cellphone<span style='margin-left:60px'>:</span><span class='smallline' style='min-width:220;'>".$cp."</span></p>";
                      echo "<p>E-mail Address<span style='margin-left:37px'></span>: <span class = 'line'>". $email  ."</span><span style='margin-left:139px'>:</span><span class='smallline' style='min-width:225;'>".$cp2."</span></p>";
                     echo "<p>Date of Birth<span style='margin-left:54px'></span>: <span class = 'line'  style='min-width:398; margin-right:1px;'>". $dob  ."</span>Birth of Place<span style='margin-left:33px'>:</span><span class='smallline' style='min-width:230;'>".$pob."</span></p>";
                    echo "<p>Civil Status<span style='margin-left:65px'></span>: <span class = 'line'>". $status  ."</span>Citizenship<span style='margin-left:53px'>:</span><span class='smallline' style='min-width:230;'>".$citizenship."</span></p>";
                     echo "<p>Height<span style='margin-left:101px'></span>: <span class = 'line'>". $height  ."</span>Weight<span style='margin-left:85px'>:</span><span class='smallline' style='min-width:230;'>".$weight."</span></p>";
                    echo "<p>Religion<span style='margin-left:85px'></span>: <span class = 'line'>". $religion;
                    echo "<p>Spouse<span style='margin-left:97px'></span>: <span class = 'line'>". $spouse  ."</span>Occupation<span style='margin-left:48px'>:</span><span class='smallline' style='min-width:230;'>".$occupation."</span></p>";
                    echo "<p>Name of Children<span style='margin-left:12px'></span>: <span class = 'line'>". $child1  ."</span>Date of Birth<span style='margin-left:35px'>:</span><span class='smallline' style='min-width:232;'>".$child1dob."</span></p>";
                   echo "<p><span style='margin-left:152px'></span>: <span class = 'line'>". $child2  ."</span>Date of Birth<span style='margin-left:35px'>:</span><span class='smallline' style='min-width:232;'>".$child2dob."</span></p>";
                    echo "<p><span style='margin-left:152px'></span>: <span class = 'line'>". $child3  ."</span>Date of Birth<span style='margin-left:35px'>:</span><span class='smallline' style='min-width:232;'>".$child3dob."</span></p>";
                      echo "<p>Father's Name<span style='margin-left:41px'></span>: <span class = 'line'>". $fatherName  ."</span>Occupation<span style='margin-left:47px'>:</span><span class='smallline' style='min-width:230;'>".$fatherOcc."</span></p>";
                      echo "<p>Mother's Name<span style='margin-left:33px'></span>: <span class = 'line'>". $motherName  ."</span>Occupation<span style='margin-left:47px'>:</span><span class='smallline' style='min-width:230;'>".$motherOcc."</span></p>";
                       echo "<p>Language or dialect spoken and written<span style='margin-left:2px;'></span>:<span class = 'line' style = 'min-width:625px'>" . $language."</p>";
                        echo "<p>Person to be contacted in case of emergency<span style='margin-left:2px;'></span>:<span class = 'line' style = 'min-width:589px'>" . $emergencyPerson."</p>";
                         echo "<p>Their Cellphone Number<span style='margin-left:2px;'></span>:<span class = 'line' style = 'min-width:735px'>" . $emergencyPersonNum."</p>";
               echo "</div>";
                 echo "</div>";
            echo "<div class = 'divheaderblack'>";
                    echo "<h2> Educational Background </h2>";
          echo "</div>"; 
          
            echo "<div class = 'divforcontent'>";
            echo "<div class = 'divrow'>";
                    echo "<p>Elementary <span style='margin-left:35px;margin-right'>:</span><span class='line' style='min-width:500px;'>".$elem . "</span> Year Graduated<span style='margin-left:10px;' >:</span><span class = 'line' style = 'min-width:150px'>" . $elemyear . " </p>";
                     echo "<p>High School<span style='margin-left:33px'>:</span><span class='line'style='min-width:500px;'  >".$hs . "</span>Year Graduated<span style='margin-left:10px;' >:</span> <span class = 'line' style = 'min-width:150px'>" . $hsyear . "</p>";
                      echo "<p>College<span style='margin-left:73px'>:</span><span class='line'style='min-width:500px;'  >".$college . "</span>Year Graduated<span style='margin-left:10px;' >:</span> <span class = 'line' style = 'min-width:150px'>" . $collegeyear . "</p>";
                       echo "<p>Degree Received<span style='margin-left:1px'>: </span><span class = 'line' style = 'min-width:790px'>".$degree."</p>";
                        echo "<p>Special Skills<span style='margin-left:22px'> :</span><span class = 'line' style = 'min-width:792px'>".$skills."</p>";
               echo "</div>";
                  echo "</div>";

                   echo "<div class = 'divheaderblack'>";
                    echo "<h2> Employment Record </h2>";
                 echo "</div>"; 
                 
                  echo "<div class = 'divforcontent'>";
            echo "<div class = 'divrow'>";
                    
                     echo "<p>Company Name<span style='margin-left:22px'>:</span><span class = 'line' style = 'min-width:780px'>".$compname."</p>";
                     echo "<p>Position<span style='margin-left:85px'>:</span><span class = 'line' style = 'min-width:400px'>".$position."</span>from:</span><span class = 'line' style = 'min-width:155px'>".$from."</span>to:<span class = 'line' style = 'min-width:155px'>".$to."</span></p>";
            
                    echo "<p>Company Name<span style='margin-left:22px'>:</span><span class = 'line' style = 'min-width:780px'>".$charcompname2."</p>";
                     echo "<p>Position<span style='margin-left:85px'>:</span><span class = 'line' style = 'min-width:400px'>".$position2."</span>from:</span><span class = 'line' style = 'min-width:155px'>".$from2."</span>to:<span class = 'line' style = 'min-width:155px'></span></p>";
                      echo "</div>"; 
                        echo "</div>"; 


                         echo "<div class = 'divheaderblack'>";
                    echo "<h2> Character Reference </h2>";
                 echo "</div>"; 

                  echo "<div class = 'divforcontent'>";
            echo "<div class = 'divrow'>";
                  echo "<p>Name<span style='margin-left:85px'>:</span><span class = 'line' style = 'min-width:410px'>".$charname."</span>Company<span style='margin-left:50px;'>:</span></span><span class = 'line' style = 'min-width:250px'>".$charcompname."</span></p>";
                  echo "<p>Position<span style='margin-left:85px'>:</span><span class = 'line' style = 'min-width:400px'>".$charpos."</span>Contact No.<span = style='margin-left:25px;'>:</span></span><span class = 'line' style = 'min-width:250px'>".$charcp."</p>";

                  echo "<p>Name<span style='margin-left:85px'>:</span><span class = 'line' style = 'min-width:410px'>".$charname2."</span>Company<span style='margin-left:50px;'>:</span></span><span class = 'line' style = 'min-width:250px'>".$charcompname2."</span></p>";
                  echo "<p>Position<span style='margin-left:85px'>:</span><span class = 'line' style = 'min-width:400px'>".$charpos2."</span>Contact No.<span = style='margin-left:25px;'>:</span></span><span class = 'line' style = 'min-width:250px'>".$charcp2."</p>";
             echo "</div>"; 
              echo "</div>"; 

               echo "<div class='divlast'>'";
                    echo "<div class='divforcontent2'>";
                     echo "<p>Res. Cert. Num<span style='margin-left:20px'>:</span><span class = 'line' style = 'min-width:350px'>".$certnum."</span></p>";
                     echo "<p>Issued at<span style='margin-left:62px'>:</span><span class = 'line' style = 'min-width:350px'>".$issue."</span></p>";
                      echo "<p>Issued on<span style='margin-left:58px'>:</span><span class = 'line' style = 'min-width:350px'>".$issuedate."</span></p>";
                       echo "<p>SSS<span style='margin-left:92px'>:</span><span class = 'line' style = 'min-width:350px'>".$sss."</span></p>";
                       echo "<p>TIN<span style='margin-left:92px'>:</span><span class = 'line' style = 'min-width:350px'>".$tin."</span></p>";
                       echo "<p>NBI No.<span style='margin-left:64px'>:</span><span class = 'line' style = 'min-width:350px'>".$tin."</span></p>";
                       echo "<p>Passport No.<span style='margin-left:37px'>:</span><span class = 'line' style = 'min-width:350px'>".$passport."</span></p>";
                      echo "</div>";
                      echo "<div class = 'divempty'>";
                        echo "<p> I here certify that the above information is true and correct to the best of my knowledge and belief. I also understand that any misinterpretation wil be considered reason for withdaral of an offer or subsequent dismissal if employed";
                        echo "<br><br><br><br><br><br><br><br>";
                        echo "<span class = 'line'></span>";
                        echo "<p style='text-align:center;'>Applicant's Signature</p>";
                       echo "</div>";
                echo "</div>";
 echo "</div>";
       
    }
    ?>