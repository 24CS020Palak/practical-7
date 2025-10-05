<?php
session_start();

// If user already logged in → redirect to welcome
if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}

// Check if login form is submitted
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Mock credentials
    $valid_username = "student";
    $valid_password = "12345";

    // If credentials match
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username;

        // Remember me → store in cookie for 1 day
        if (!empty($_POST['remember'])) {
            setcookie("username", $username, time() + (86400), "/");
            setcookie("password", $password, time() + (86400), "/");
        } else {
            // Remove cookies if not checked
            setcookie("username", "", time() - 3600, "/");
            setcookie("password", "", time() - 3600, "/");
        }

        header("Location: welcome.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login Form</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="username" value="<?php if(isset($_COOKIE['username'])) echo $_COOKIE['username']; ?>" required>

        <label>Password:</label>
        <input type="password" name="password" value="<?php if(isset($_COOKIE['password'])) echo $_COOKIE['password']; ?>" required>

        <div class="remember">
            <input type="checkbox" name="remember" <?php if(isset($_COOKIE['username'])) echo "checked"; ?>> Remember Me
        </div>

        <input type="submit" name="login" value="Login">
    </form>
</div>
</body>
</html>
