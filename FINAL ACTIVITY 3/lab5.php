<!DOCTYPE html>
<html>
<body>

<!--
Lab 5: Prevent XSS
Objective: Secure user input.

Instructions:
1. Use htmlspecialchars() when displaying input.
2. Test with <script>alert('XSS')</script>.
-->

<form method="post" action="">
 Name: <input type="text" name="name">
 <input type="submit">
</form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    
if(empty($_POST["name"])) {
 echo "Name is required";
} else {
 $name = htmlspecialchars($_POST['name']);
 echo "Hello, " . $name;
}

}
?>

</body>
</html>