<?php

require_once "../auth.php";

requireRole("faculty");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>
</head>

<body>

<h1>Faculty Dashboard</h1>

<p>Welcome, Faculty.</p>

<p>
    Logged in as:
    <?php echo htmlspecialchars($_SESSION["email"]); ?>
</p>

<p>
    User ID:
    <?php echo $_SESSION["user_id"]; ?>
</p>

<a href="../logout.php">Logout</a>

</body>
</html>