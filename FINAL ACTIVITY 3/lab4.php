<!DOCTYPE html>
<html>
<body>

<!--
Lab 4: Form Validation (Required Fields)
Objective: Validate empty input.

Instructions:
1. Check if Name and Email are empty.
2. Show error message if empty.
-->

<form method="post" action="">
 Name: <input type="text" name="name">
 <input type="submit">
</form>

<?php
if(empty($_POST["name"])) {
 echo "Name is required.";
} else {
 echo "Hello, " . $_POST['name'];
}

?>

</body>
</html>