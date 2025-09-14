<h1> Case Study 3 </h1>

<!-- <form method = "POST" action="index.php"> -->

<style> 
  table {
    border:1px solid black;
    border-collapse: collapse;
    width: 100%;
  }
td {
  border:1px solid black;
  text-align: center;
}
</style>

<label for="rowInput">Enter Max Row Number: </label>
<input type="number" id="rowInput" name ="rowInput" oninput="test()" placeholder="Enter Row:">

<br><br>
<label for="rowInput">Enter Max Column Number: </label>
<input type="number" id="columnInput" name ="columnInput" oninput="test()" placeholder="Enter Colaumn:">



<br><br>

<div id="table">
  
<span id="testing"></span>

</div>
<script>
    function test() {
        let row = document.getElementById("rowInput").value;
        let column = document.getElementById("columnInput").value;
        let rows = parseInt(row);
        let columns = parseInt(column);

        let content = '<table>';

        content += '<tr><td>X</td>';
          for(let i = 1; i <=row; i++) {
             if(i % 2 != 0) {  content += "<td style='background-color:yellow'><b>" + i + "</b></td>";}
              if(i%2 ==0){content += "<td>" + i + "</td>";}
       
       }
     content +=  '</tr>';
     for(let i = 1; i <= row; i++) {
      content += "<tr>";
      for(let j =1; j<=column;j++)
        {
          if(j==2) {
            j-1;

            if(i % 2 != 0) {  content += "<td style='background-color:yellow'><b>" + i + "</b></td>";}
            if(i % 2 == 0){content += "<td>" + i + "</td>";} 
          }
           if((i * j) % 2 != 0) {  content += "<td style='background-color:yellow'><b>" + i *j + "</b></td>";}
            if((i * j)  % 2 == 0){content += "<td>" + i *j + "</td>";} 
        }
     }
     content += '</table>';
    document.getElementById("table").innerHTML = content;
    
}

test();
    
</script>



<?php
// if (isset($_POST['rowInput']) && isset($_POST['columnInput'])) 
//    { 
//     $row = $_POST["rowInput"];
//     $column = $_POST['columnInput'];
//     echo "<table style = 'border:1px;border-collapse: collapse; width:100%'>";
//     echo "<tr style='font-weight:bold;'>'";
//    echo "<td> X </td>";
//    for($i=1;$i <= $column; $i++ ){
//    echo "<td>$i</td>";}
//     echo "</tr>";
//    for($i =1; $i <= $row; $i++) {
//        echo "<tr>";
//     for($j =1; $j <= $column; $j++) {
//             if($j == 2){ $j-1;
//                 if($i % 2 !=0){ 
//                      echo ("<td style = 'background-color:yellow;'><b>". $i .  "</b></td>");
//                     }
//          if ($i % 2 ==0){
//             echo ("<td>". $i . "</td>");  
//          }                
//     }
//         if(($i * $j) % 2 != 0 ){ echo ("<td style = 'background-color:yellow;'><b>". $i *  $j . "</b></td>");}

//         if(($i * $j) % 2 == 0) {
//             echo ("<td>" . $i * $j . "</td>");
//         }
//     }
//    }
// }
?>
