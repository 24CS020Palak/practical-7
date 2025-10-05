<?php
session_start();

// Restrict access if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($username); ?> 🎉</h2>
    <p>You are successfully logged in.</p>
    <a href="logout.php" class="btn">Logout</a>
</div>
</body>
</html>
