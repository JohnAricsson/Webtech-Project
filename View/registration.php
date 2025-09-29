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
    <title>Online Bus Ticketing System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">
    <div class="container">
        <h2>City Bus System - Registration</h2>
        <form class="form" id="registerForm" method="POST" action="../Controller/registrationAction.php"
            autocomplete="off">
            <label for="fname">First Name</label>
            <input type="text" id="fname" name="fname" placeholder="Enter first name"
                value="<?php echo $old['fname'] ?? '' ?>">
            <span><?php echo $errors['fname'] ?? '' ?></span>

            <label for="lname">Last Name</label>
            <input type="text" id="lname" name="lname" placeholder="Enter last name"
                value="<?php echo $old['lname'] ?? '' ?>">
            <span><?php echo $errors['lname'] ?? '' ?></span>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter email"
                value="<?php echo $old['email'] ?? '' ?>">
            <span><?php echo $errors['email'] ?? '' ?></span>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Choose a username"
                value="<?php echo $old['username'] ?? '' ?>">
            <span><?php echo $errors['username'] ?? '' ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter password">
            <span><?php echo $errors['password'] ?? '' ?></span>

            <label for="confirm-pass">Confirm Password</label>
            <input type="password" id="confirm-pass" name="confirm-pass" placeholder="Confirm password">
            <span><?php echo $errors['confirm-pass'] ?? '' ?></span>

            <label>Gender</label>
            <div class="radio-group">
                <input type="radio" id="male" name="gender" value="male" <?php if (($old['gender'] ?? '') === 'male')
                    echo "checked"; ?>>
                <label for="male">Male</label>
                <input type="radio" id="female" name="gender" value="female" <?php if (($old['gender'] ?? '') === 'female')
                    echo "checked"; ?>>
                <label for="female">Female</label>
            </div>
            <span><?php echo $errors['gender'] ?? '' ?></span>

            <label for="city">City</label>
            <select id="city" name="city">
                <option value="">Select City</option>
                <option value="dhaka" <?php if (($old['city'] ?? '') === 'dhaka')
                    echo "selected"; ?>>Dhaka</option>
                <option value="chittagong" <?php if (($old['city'] ?? '') === 'chittagong')
                    echo "selected"; ?>>Chittagong
                </option>
                <option value="rajshahi" <?php if (($old['city'] ?? '') === 'rajshahi')
                    echo "selected"; ?>>Rajshahi
                </option>
                <option value="sylhet" <?php if (($old['city'] ?? '') === 'sylhet')
                    echo "selected"; ?>>Sylhet</option>
                <option value="barishal" <?php if (($old['city'] ?? '') === 'barishal')
                    echo "selected"; ?>>Barishal
                </option>
                <option value="khulna" <?php if (($old['city'] ?? '') === 'khulna')
                    echo "selected"; ?>>Khulna</option>
                <option value="rangpur" <?php if (($old['city'] ?? '') === 'rangpur')
                    echo "selected"; ?>>Rangpur</option>
            </select>
            <span><?php echo $errors['city'] ?? '' ?></span>

            <button type="submit">Register</button>
        </form>
        <div class="links">
            <a href="login.php">Back to Login</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>