<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $_SESSION['user_data'] = $_POST;
  
  header("Location: welcome.php");
  exit();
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
  <?php include 'registerationForm.html'; ?>
</body>
</html>