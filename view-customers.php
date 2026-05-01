<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer List</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
    th { background-color: #28a765; color: white; }
    tr:nth-child(even) { background-color: #f2f2f2; }
  </style>
</head>
<body>
  <h1>Registered Customers</h1>
  
  <?php if (file_exists("customers.txt")): ?>
    <table>
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Address</th>
          <th>Country</th>
          <th>Gender</th>
          <th>Skills</th>
          <th>Username</th>
          <th>Department</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $handle = fopen("customers.txt", "r");
        if ($handle) {
          while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (empty($line)) continue;

            $columns = explode("|", $line);
            echo "<tr>";
            foreach ($columns as $column) {
              echo "<td>" . htmlspecialchars(trim($column)) . "</td>";
            }
            echo "</tr>";
          }
          fclose($handle);
        }
        ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No customers found.</p>
  <?php endif; ?>
  
  <p><a href="register.php">Back to Registration</a></p>
</body>
</html>