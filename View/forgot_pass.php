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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">
    <div class="container">
        <h2>Reset Password</h2>
        <form class="form" id="resetForm" method="POST" action="../Controller/forgotAction.php" autocomplete="off">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email"
                value="<?php echo $old['email'] ?? ''; ?>">
            <span><?php echo $errors['email'] ?? ''; ?></span>

            <label for="new-password">New Password</label>
            <input type="password" id="new-password" name="new-password" placeholder="Enter new password">
            <span><?php echo $errors['new-password'] ?? ''; ?></span>

            <label for="confirm-pass">Confirm New Password</label>
            <input type="password" id="confirm-pass" name="confirm-pass" placeholder="Re-enter new password">
            <span><?php echo $errors['confirm-pass'] ?? ''; ?></span>

            <button type="submit">Update Password</button>
        </form>
        <div class="links">
            <a href="login.php">Back to Login</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>