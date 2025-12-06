<form action="insert.php" method="post" enctype="multipart/form-data">
<label>Name</label>
<input type="text" name="name">
<label> Email: </label>
<input type="text" name="email">
<label> Passowrd: </label>
<input type="password" name="password">
<select name="type">
    <option value="faculty">
        Faculty
    </option>
    <option value="admin">
        Admin
    </option>
</select>
<input type="file" name="imageToUpload">

<input type="submit" value="Log-in">
</form>

<h3>Already Have an account?</h3>
<button><a href="login.php">Register</a></button>

