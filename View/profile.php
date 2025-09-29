<?php
session_start();
include '../Controller/background.php';
include '../Model/profileUpdate.php';

$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old'], $_SESSION['errors']);

$username = $_SESSION['username'] ?? '';
if (!$username) {
    header("Location: login.php");
    exit();
}

$user = getUserByUsername($username);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Profile - City Bus System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">
    <div class="container" id="profile">
        <h2>User Profile</h2>

        <form class="form" method="POST" action="../Controller/profileAction.php" novalidate autocomplete="off">
            <div>
                <label>Username:</label>
                <input type="text" name="username" value="<?php echo $user['Username']; ?>" readonly>
            </div>

            <div>
                <label>Password:</label>
                <input type="password" name="password" value="<?php echo $user['Password']; ?>" required>
                <span><?php echo $errors['password'] ?? ''; ?></span>
            </div>

            <div>
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo $user['Email']; ?>" required>
                <span><?php echo $errors['email'] ?? ''; ?></span>
            </div>

            <div>
                <button type="submit">Update</button>
            </div>
        </form>
    </div>
</body>

</html>