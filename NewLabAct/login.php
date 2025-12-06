<form action="logincheck.php" method="post">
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
<input type="submit" value="Log-in">
</form>

<h3>Don't have an account?</h3>
<button><a href="register.php">Register</a></button>


