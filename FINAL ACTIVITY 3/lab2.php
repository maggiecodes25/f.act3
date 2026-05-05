<!DOCTYPE html>
<html>
<body>

<!-- Lab 2: Using POST Method
Objective: Understand the difference between GET and POST.

Instructions:
1. Modify Lab 1 to use POST.
2. Display the input using $_POST. -->

<form method="post" action="">
 Name: <input type="text" name="name">
 <input type="submit">
</form>

<?php
if(isset($_POST['name'])) {
 echo "Hello, " . $_POST['name'];
}

/*
Also used to get input from the form and display it on the screen
after it was submitted, but unlike $_GET, the data isn't visible in the URL
after the form is submitted when using $_POST.
*/
?>

</body>
</html>