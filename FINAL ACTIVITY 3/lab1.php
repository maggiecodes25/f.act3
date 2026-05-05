<!DOCTYPE html>
<html>
<body>

<!--
Lab 1: Basic Form Creation
Objective: Create a simple HTML form and display user input.

Instructions:
1. Create a form with:
   - Name (text input)
   - Submit button
2. Use the GET method.
3. Display the entered name using PHP.
-->

<form method="get" action="">
 Name: <input type="text" name="name">
 <input type="submit">
</form>

<?php
if(isset($_GET['name'])) {
 echo "Hello, " . $_GET['name'];
}

/*
Used to get input from the form and display it on the screen
after it was submitted. The data is also visible in the URL
after the form is submitted.
*/
?>

</body>
</html>