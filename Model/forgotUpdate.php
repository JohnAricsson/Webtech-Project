<?php
function updatePassword($email, $newPassword)
{
    $servername = "localhost";
    $usernameDB = "root";
    $passwordDB = "";
    $dbname = "webtech";

    $conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM users WHERE Email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 0) {
        session_start();
        $_SESSION['errors']['email'] = "Email not found";
        mysqli_close($conn);
        header("Location: ../View/forgot_pass.php");
        exit();
    }

    $sqlUpdate = "UPDATE users SET Password='$newPassword' WHERE Email='$email'";
    mysqli_query($conn, $sqlUpdate);

    mysqli_close($conn);
}
