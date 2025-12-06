<?php
$id = $_GET['id'];

?>

<form action = "insertf.php" method="post">
<label>Add feature </label>
<input type="text" name="id" value="<?php echo $id ?>" hidden>
<input type="text" name="feature">
<input type="submit">
</form>



