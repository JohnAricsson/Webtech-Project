<?php
function registerUser($fname, $lname, $email, $username, $password, $gender, $city, $usertype)
{
    $servername = "localhost";
    $usernameDB = "root";
    $passwordDB = "";
    $dbname = "webtech";
    $usertype = "user";

    $conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO users (FirstName, LastName, Email, Username, Password, Gender, City, Usertype)
            VALUES ('$fname', '$lname', '$email', '$username', '$password', '$gender', '$city', '$usertype')";

    if (!mysqli_query($conn, $sql)) {
        session_start();
        $_SESSION['errors']['general'] = "Registration failed. Please try again.";
        mysqli_close($conn);
        header("Location: ../View/registration.php");
        exit();
    }

    mysqli_close($conn);
}
