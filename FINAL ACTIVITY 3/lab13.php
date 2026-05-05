<!DOCTYPE html>
<html>
<body>

<!--
Lab 13: Password Input
Objective: Handle sensitive data.

Instructions:
1. Add password field.
2. Use POST method.
3. Do not display password directly.
-->

<form method="post" action="">
 Password: <input type="password" name="psw">
 <input type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$psw = $_POST['psw'] ?? '';

if(empty($psw)) {
 echo "Password is required.";
} else {
 echo "Done with Password.";
}

}
?>

</body>
</html>