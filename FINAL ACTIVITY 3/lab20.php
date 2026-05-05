<!DOCTYPE html>
<html>
<body>

<!--
Lab 20: Mini Project – Student Registration Form
Objective: Apply all concepts.
Instructions:
 Create a complete form with:
   - Name
   - Email
   - Gender
   - Course
   - Hobbies
   - Message

Requirements:
 ✔ Validation
 ✔ Sanitization
 ✔ Clean output
 ✔ Error handling
-->

<h1>STUDENT REGISTRATION FORM</h2>
<br><br>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

<?php

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$gender = $_POST['gender'] ?? '';
$course = $_POST['course'] ?? '';
$hbs = $_POST['hobbies'] ?? [];
$message = $_POST['message'] ?? '';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

// NAME
if (empty($name)) {
    echo "Name is required.<br>";
} else {
    echo "Done with name.<br>";
}

// EMAIL
if (empty($email)) {
    echo "Email is required.<br>";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email.<br>";
} else {
    echo "Done with email.<br>";
}

// GENDER
if (empty($gender)) {
    echo "Please select gender.<br>";
} else {
    echo "Done with gender.<br>";
}

// COURSE
if (empty($course)) {
    echo "Please select course.<br>";
} else {
    echo "Done with course.<br>";
}

// HOBBIES
if(empty($hbs)) {
 echo "Select at least one hobby.<br>";
} else {
 echo "Done with hobbies.";
}

// MESSAGE
if (empty($message)) {
    echo "Message is required.<br>
    <br>";
} else {
    echo "<br>Done with message.<br>
    <br>";
}

}
?>

Name:
<input type="text" name="name" required
value="<?php echo htmlspecialchars($name); ?>">
<br><br>

Email:
<input type="text" name="email" required
value="<?php echo htmlspecialchars($email); ?>">
<br><br>

Gender:
<input type="radio" name="gender" value="female" required
<?php if($gender == "female") echo "checked"; ?>>Female

<input type="radio" name="gender" value="male" required
<?php if($gender == "male") echo "checked"; ?>>Male

<input type="radio" name="gender" value="other" required
<?php if($gender == "other") echo "checked"; ?>>Other
<br><br>

Course:
<select name="course" required>
    <option value="">--COURSES--</option>
    <option value="BSIT" <?php if($course == "BSIT") echo "selected"; ?>>BSIT</option>
    <option value="BSOA" <?php if($course == "BSOA") echo "selected"; ?>>BSOA</option>
    <option value="CSS" <?php if($course == "CSS") echo "selected"; ?>>CSS</option>
    <option value="HRM" <?php if($course == "HRM") echo "selected"; ?>>HRM</option>
</select>
<br><br>

 Hobbies:<br>
<?php $hbs = $_POST['hobbies'] ?? []; ?>

<input type="checkbox" name="hobbies[]" value="Reading" required
<?php if(in_array("Reading", $hbs)) echo "checked"; ?>>
Reading<br>

<input type="checkbox" name="hobbies[]" value="Gaming"
<?php if(in_array("Gaming", $hbs)) echo "checked"; ?>>
Gaming<br>

<input type="checkbox" name="hobbies[]" value="Watching Movies/Series"
<?php if(in_array("Watching Movies/Series", $hbs)) echo "checked"; ?>>
Watching Movies/Series<br>

Message:
<textarea name="message" required><?php echo htmlspecialchars($message); ?></textarea>
<br><br>

<input type="submit"><br><br>

<button type="button" onclick="window.location.href='lab20.php'">
Reset
</button>

</form>

</body>
</html>