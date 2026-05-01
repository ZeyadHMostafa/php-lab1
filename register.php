<?php
session_start();
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty($_POST['first_name']))    $errors['first_name'] = "First name is required";
  if (empty($_POST['last_name']))     $errors['last_name'] = "Last name is required";
  if (empty($_POST['username']))      $errors['username'] = "Username is required";
  if (strlen($_POST['password']) < 6) $errors['password'] = "Password must be 6+ chars";
	if (empty($_POST['gender']))        $errors['gender'] = "Please select your gender.";
  if (($_POST['captcha'] ?? '') !== 'ABC12') $errors['captcha'] = "Invalid captcha";

	if (empty($errors)) {
		$fname   = str_replace("|", "-", $_POST['first_name']);
		$lname   = str_replace("|", "-", $_POST['last_name']);
		$address = str_replace(["|", "\n", "\r"], ["-", " ", ""], $_POST['address']);
		$country = str_replace("|", "-", $_POST['country']);
		$gender  = $_POST['gender'] ?? 'N/A';
		$skills  = isset($_POST['skills']) ? implode(", ", $_POST['skills']) : 'None';
		$user    = $_POST['username'];
		$dept    = $_POST['department'] ?? 'OpenSource';

		$line = "$fname | $lname | $address | $country | $gender | $skills | $user | $dept" . PHP_EOL;
		file_put_contents("customers.txt", $line, FILE_APPEND);
    
    $_SESSION['user_data'] = $_POST;
    header("Location: welcome.php");
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>Register Account</h1>
	<?php if (!empty($errors)): ?>
    <div class="error-summary">
      Please fix the highlighted errors below.
    </div>
  <?php endif; ?>
  <?php include 'registerationForm.php'; ?>
</body>
</html>