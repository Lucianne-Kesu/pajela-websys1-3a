<?php

    $score = $_GET['score'];
    $name = $_GET['name'];
    

if($score <=100 & $score >=95) {
    $grade = "A";
$remark = "Outstanding Performance!";

}

else if($score >=90 & $score <=94) {
      $grade = "B";
$remark = "Great Job!";
}

else if($score >=85 & $score <=89) {
      $grade = "C";
$remark = "Good effort, keep it up!";
}

else if($score >=75 & $score <=84) {
      $grade = "D";
$remark = "Work harder next time.";
}

else if($score <75) {
      $grade = "F";
$remark = "You need to improve.";
}

echo "name: $Name <br>"; 
echo "score: $Score  <br>";
echo "grade: $Grade  <br>";
echo "remark: $Remark  <br>";
?>
<!-- 
95-100 = Excellent == "Outstanding Performance!"
90-94 = Very Good == "Great Job!"
85-89 = Good == "Good effort, keep it up!"
75-84 = Needs Improvement == "Work Harder Next Time:"
< 75 = Failed == "You need to improve."

-->