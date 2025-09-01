 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        body {
            margin: 0px;
            padding: 0px;
            text-align: center;
        }
        .mainDiv {
            margin-left: 30%;
 
            width: 800px;
            height: 1250px;
            border: 5px solid black;
        }
        .blueDiv {
          margin-top: 2%;
          display: flex;
            background-color:#0a5d9b;
            color: white;

        }
        img {
          margin-top: 1%;
            width: 200px;
            height: 250px;
            margin-left: 10px;
              margin-right: 10px;
        }
        .blockDiv1 {
         display: block;
        }
        .blockDiv2 {
          margin-top: 10%;
          padding-left: 5%;
          border-left: solid 1px white;
        }
        h3 {
          text-align: left;

        }
        .leftP {
          text-align: left;
        }
        .divDivide {
          display: flex;
          margin-left: 7%;
          margin-right: 5%;
          
        }
    .ul2 {
      justify-items: center;

    }
        hr {
          margin-left: 2.5%;
             margin-right: 2.5%;
          height: 2px;

          background-color: black;
        }

        .blockDiv3 {
  margin-left: 10%;
  text-align: left;

        }
        .blockDiv4 {
  margin-left: 7%;
  text-align: left;
        }
               .blockDiv5 {
  margin-left: 10%;
  text-align: left;
        }
        li {padding: 0%;
        text-align: left;
        
        }
    </style>

     <?php
        $phonenum = "09661523674";
        $emailadd = "22ur0684@psu.edu.ph";
        $linkedIn = "John Philip Pajela";
        $gitLab = "N/A";
        $address = "Inamotan Manaoag Pangasinan";
        $dob = "04 December 2004";
        $gender = "Male";
        $nationality = "Filipino";
   
        echo "<div class='mainDiv'> <div class = 'blueDiv'>";
               echo "<img src = 'img/IDpic.jpeg' width='100px' height='100px'>";
                     
                echo "<div class = 'blockDiv1'>";
                     echo "<h1> John Philip Pajela </h1>";
                     echo "<h2> N/A</h2>";
                      echo "<p class='leftP'>Phonhe Number: " . "$phonenum</p>";
                      echo "<p class='leftP'>Email: " . "$emailadd</p>";
                      echo "<p class='leftP'>LinkedIn:" . "$linkedIn </p>";
                     echo "<p class='leftP'>GitLab: " . "$gitLab </p>";
                     echo "</div>";
                      
                     echo "<div class = 'blockDiv2'>";
                    
                      echo "<p class='leftP'>Address:  " . "$address</p>";
                      echo "<p class='leftP'>Email: " . "$dob</p>";
                      echo "<p class='leftP'>LinkedIn:" . "$gender</p>";
                     echo "<p class='leftP'>GitLab: " . "$nationality </p>";
                        echo "</div>";
        echo "</div>";
        $description = "Video Game Player Degenerate finding renewed purpose in life, in particular the adventures the world of IT has in store. Some experience in HTML/CSS and php, C#, C++, Dart and Flutter. Determined to pursue improvement in order to participate in some way in developing entertainment medias as I enjoyed them myself";
        echo "<p> $description </p>";

           echo "<h3 style='margin-left: 7%;'>Education</h3>";
         echo "<hr>";
         
          echo "<div class='divDivide'>";
          $educationPrimaryAcadYear = "2011-2016";
          $educationPrimary = "Inamotan Elementary School";
         echo "<p><strong>$educationPrimaryAcadYear</strong></p>";
         echo "<div class='blockDiv3'>
         
         <p><strong>Elementary Diploma</strong></p>
          <p>  </p>
          <br>
         
         </div>
         </div>
         ";   

         echo "<div class='divDivide'>";
          $educationSecondaryJuniorAcadYear = "2016-2020";
         echo "<p><strong>$educationSecondaryJuniorAcadYear</strong></p>";
        $educationSecondaryJunior = "Camillus College of Manaoag Pangasinan";
         echo "<div class='blockDiv3'>
         
         <p><strong>High School Diploma</strong></p>
          <p> $educationSecondaryJunior </p>
          <br>
         
         </div>
         </div>
         ";   

          echo "<div class='divDivide'>";
          $educationSecondarySeniorAcadYear = "2020-2022";
         echo "<p><strong>$educationSecondarySeniorAcadYear</strong></p>";
         $educationSecondarySenior = "Camillus College of Manaoag Pangasinan";
         echo "<div class='blockDiv3'>
         
         <p><strong>Senior High School Diploma</strong></p>
          <p> $educationSecondaryJunior </p>
          <br>
         
         </div>
         </div>
         ";   

            echo "<div class='divDivide'>";
           $educationTertiaryAcadYear = "2022-present";
         echo "<p><strong>$educationTertiaryAcadYear</strong></p>";
   $educationTertiary = "Pangasinan State University Urdaneta Campus";
      $major = "Mobile and Web Development";
         echo "<div class='blockDiv4'>
         <p><strong>Bachelor of Science in Information Technology </strong></p>
          <p>$educationTertiary</p>
         <br>
          <p>Major</p>
       
            <ul>
            <li>$major</li>
            </ul>
         </div>
         </div>
         ";   
       
      echo "<h3 style='margin-left: 7%;'>Experience</h3>";
       echo "<hr>";  
           echo "<div class='divDivide'>";

         echo "<p><strong>Present</strong></p>";
            echo "<div class='blockDiv5'>";
            echo "<h3>N/A</h3>";
            echo "</div>";
   echo "</div>";
    
       echo "<h3 style='margin-left: 7%;'>Skills</h3>";
         echo "<hr>";  
          $skills = ["Html","PHP","Dart","Flutter","C#","C++"];
          echo "<ul class='ul2'>
            <li>$skills[0]</li>
             <li>$skills[1]</li>
              <li>$skills[2]</li>
               <li>$skills[3]</li>
                <li>$skills[4]</li>
          </ul>";

         echo "</div>";
        echo "</div>";
    

?> 
</body>
</html> 

