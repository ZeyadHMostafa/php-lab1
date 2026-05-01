<link rel="stylesheet" href="style.css">
<?php
session_start();

if (!isset($_SESSION['user_data'])) {
  header("Location: register.php");
  exit();
}

?>