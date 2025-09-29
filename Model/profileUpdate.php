<?php
function getUserByUsername($username)
{
    $servername = "localhost";
    $usernameDB = "root";
    $passwordDB = "";
    $dbname = "webtech";

    $conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT Username, Email, Password FROM users WHERE Username='$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    mysqli_close($conn);
    return $user;
}

function updateUserProfile($username, $email, $password)
{
    $servername = "localhost";
    $usernameDB = "root";
    $passwordDB = "";
    $dbname = "webtech";

    $conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "UPDATE users SET Email='$email', Password='$password' WHERE Username='$username'";
    mysqli_query($conn, $sql);

    mysqli_close($conn);
}
