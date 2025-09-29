<?php

session_start();
include '../Controller/background.php';

$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old']);
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>City Bus System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">
    <div class="container">
        <h2>City Bus System</h2>

        <form class="form" id="loginform" method="POST" action="../Controller/LoginAction.php" autocomplete="off">
            <label for="username">Username</label>
            <input type="text" id="username" placeholder="Enter username" name="username"
                value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>">
            <span><?php echo $errors['username'] ?? ''; ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" placeholder="Enter password" name="password">
            <span><?php echo $errors['password'] ?? ''; ?></span>

            <span><?php echo $errors['login'] ?? ''; ?></span><br>

            <button type="submit">Login</button>
        </form>
        <div class="links">
            <a href="registration.php">Register</a> |
            <a href="forgot_pass.php">Forgot Password?</a>
        </div>
        <div>
            <form method="POST" style="margin: 20px;">
                <label for="bgColor">Choose Background Color:</label>
                <input type="color" id="bgColor" name="bgColor" style="margin-bottom:20px"
                    value="<?php echo $backgroundColor; ?>">
                <button type="submit">Set Background</button>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>