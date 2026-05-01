<?php
session_start();

if (!isset($_SESSION['user_data'])) {
  header("Location: register.php");
  exit();
}

$data = $_SESSION['user_data'];

$gender = $data['gender'] ?? '';
$title = "Mr/Miss"; 
if ($gender === 'male') $title = "Mr";
if ($gender === 'female') $title = "Miss";

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="welcome-container">
    <h1>Welcome!</h1>
    <p>Thanks **<?= $title ?> <?= $data['first_name'] ?> <?= $data['last_name'] ?>**</p>
    <p>Please review your information:</p>
    
    <hr>
    
    <ul>
      <li><strong>Address:</strong> <?= nl2br($data['address']) ?></li>
      <li><strong>Country:</strong> <?= $data['country'] ?></li>
      <li><strong>Gender:</strong> <?= $data['gender'] ?></li>
      <li><strong>Skills:</strong> 
        <?php 
          if (isset($data['skills'])) {
            echo is_array($data['skills']) ? implode(", ", $data['skills']) : $data['skills'];
          } else {
            echo "None";
          }
        ?>
      </li>
      <li><strong>Username:</strong> <?= $data['username'] ?></li>
      <li><strong>Department:</strong> <?= $data['department'] ?? 'OpenSource' ?></li>
    </ul>

    <p><a href="register.php">Register another user</a></p>
  </div>
</body>
</html>