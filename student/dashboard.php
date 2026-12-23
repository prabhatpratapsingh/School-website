<?php

require_once "../auth.php";

requireRole("student");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
</head>

<body>

<h1>Student Dashboard</h1>

<p>Welcome, Student.</p>

<p>
    Logged in as:
    <?php echo htmlspecialchars($_SESSION["email"]); ?>
</p>

<p>
    User ID:
    <?php echo $_SESSION["user_id"]; ?>
</p>

<a href="../clgweb.php">Logout</a>

</body>
</html>