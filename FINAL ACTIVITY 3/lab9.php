<!DOCTYPE html>
<html>
<body>

<!--
Lab 9: Textarea Input
Objective: Handle larger text input.

Instructions:
1. Add a message box (textarea).
2. Display the message after submission.
-->

<form method="post" action="">
 Message: <textarea name="message" rows="5" cols="50"></textarea>
 <input type="submit">
</form>

<?php
if(empty($_POST["message"])) {
 echo "Please add a message.";
} else {
 echo "Your message: " . $_POST['message'];
}
?>

</body>
</html>