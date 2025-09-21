
<style>

form 
{
padding: 20px;
background-color: #e5e5e5ff;
border-radius: 5px;

}


input {
    align-items: center;
    border-radius: 5px;
    box-sizing: border-box;
    padding: 12px;
    border: 1px #ccc;
    margin: 8px;
    width: 100%;    
}
input[type=file] {
    align-items: center;
    border-radius: 5px;
    box-sizing: border-box;
    padding: 12px;
    border: 1px #ccc;
    margin: 8px;
    width: 100%;    
}
input[type=submit] {
    
  background-color: #4CAF50;
  color: white;
  padding: 14px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
select {
    width: 100%;
}
.inputshit 
{
     align-items: center;
    border-radius: 5px;
    box-sizing: border-box;
    padding: 12px;
    border: 1px #ccc;
    margin: 8px;
    width:43%;   
}
</style>
<h1 style="text-align:center;">Bio-Data</h1>
<form method="post" action="otherindex.php" enctype="multipart/form-data">
    <h2>Personal Data (N/A or 0 if not applicable)</h2>
    <label for="pos" > Desired Position </label> 
<input id="pos" type="text" name="pos">
<label for="name" > Name </label> 
<input id="name" type="text" name="name">
<label> Telephone Number </label> 
<input type="number" name="tel"> 
<label> Cellphone Number 1 </label> 
<input type="number" name="cp1">
<label> Cellphone Number 2 </label> 
<input type="number" name="cp2">  
<label> Email </label> 
<input type="email" name="email"> 
<label> Gender </label> 
<select name="gender"> 
    <option  value="Male"> Male </option>
    <option  value="Female"> Female </option>
</select>
<br><br>
<label>Date</label>
<input type="date" name="date1"> 
<label>Insert photo</label>
<input type="file" name="myfile">
<label> City Address </label>
<input type="text" name="cityAdd">  
<label> Provincial Address </label>
<input type="text" name="provinceAdd">
<label> Date of Birth </label>  
<input type="date" name="dob"> 

<label> Place of Birth </label>  
<input type="text" name="pob">
<label> Civil Status </label>  
<select name="status" id="">
    <option value="Single">Single</option>
     <option value="Married">Married</option>    
</select>
<br><br>
<label> Citizenship </label>  
<input type="text" name="citizenship">
<label> Height (foot) </label>  
<input type="number" name="height">
<label> Weight (kg)</label>  
<input type="number" name="weight">
<label> Religion </label>  
<input type="text" name="religion">

<label> Spouse </label>  
<input type="text" name="spouse">
<label> Occupation  </label>  
<input type="text" name="occupation">
<label> Name of Children  </label>    
<input type="text" name="child1">
<label> Date of Birth </label>
<input type="date" name="child1dob">  
<label> Name of Children </label>    
<input type="text" name="child2">
<label> Date of Birth </label>
<input type="date" name="child2dob">
<label> Name of Children </label>    
<input type="text" name="child3">
<label> Date of Birth </label>
<input type="date" name="child3dob">
<label>Father's Name</label>
<input type="text" name="fatherName">
<label>Father's Occupation </label>
<input type="text" name="fatherOcc">
<label>Mother's Name </label>
<input type="text" name="motherName">
<label>Mother's Occupation </label>
<input type="text" name="motherOcc">
<label>Langauge or dialect spoken and written</label>
<input type="text" name="language">
<label>Person to be contacted</label>
<input type="text" name="emergencyPerson">
<label>Emergency Person's Number</label>
<input type="number" name="emergencyPersonNum">
<h2>Educational Background</h2>
<label>Elementary:</label>
<input type="text" name="elem" style="" class="inputshit">
<label>Year Graduated:</label>
<input type="date" name="elemyear" style="" class="inputshit">

<label>High School</label>
<input type="text" name="hs" style="" class="inputshit">
<label>Year Graduated:</label>
<input type="date" name="hsyear" style="" class="inputshit">


<label>College:</label>
<input type="text" name="college" style="" class="inputshit">
<label>Year Graduated:</label>
<input type="date" name="collegeyear" style="" class="inputshit">
<br>
<label>Degree received:</label>
<input type="text" name="degree" style="" class="inputshit">
<label>Special Skills</label>
<input type="text" name="skills" style="" class="inputshit">
<h2>Employment Record (N/A if not applicable)</h2>
<label>Company Name </label>
<input type="text" name="compname">
<label>Position</label>
<input type="text" name="position">
<br>
<label>from</label>

<input type="date" name="from" style="" class="inputshit">
<label>to</label>
<input type="date" name="to" style="" class="inputshit">
<br>
<label>Company Name </label>
<input type="text" name="compname2">
<label>Position</label>
<input type="text" name="position2">
<br>
<label>from</label>
<input type="date" name="from2" style="" class="inputshit">
<label>to</label>
<input type="date" name="to2" style="" class="inputshit">
<h2>Character Reference (N/A if not applicable)</h2>
<label>Name</label>
<input type="text" name="charname" class="inputshit">
<label>Company </label>
<input type="text" name="charcompname" class="inputshit"> <br>
<label>Position</label>
<input type="text" name="charpos" class="inputshit">
<label>Contact No.</label>
<input type="text" name="charcp" class="inputshit">
<br><br>
<label>Name</label>
<input type="text" name="charname2" class="inputshit">
<label>Company</label>
<input type="text" name="charcompname2" class="inputshit"> <br>
<label>Position</label>
<input type="text" name="charpos2" class="inputshit">
<label>Contact No.</label>
<input type="text" name="charcp2" class="inputshit">
<h2>Papers </h2>
<label>Res. Cert No.</label>
<input type="number" name="certnum">
<label>Issued at</label>
<input type="text" name="issue" class="inputshit">
<label>Issued on</label>
<input type="date" name="issuedate" class="inputshit"> <br>
<label>SSS</label>
<input type="text" name="sss" class="inputshit">
<label>TIN</label>
<input type="number" name="tin"class="inputshit"> <br>
<label>NBI No.</label>
<input type="number" name="nbi"class="inputshit">
<label>Passport No.</label>
<input type="number" name="passport"class="inputshit">


<br>
<input type="submit">


</form>