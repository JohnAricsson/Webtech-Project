<?php
session_start();
include '../Model/registrationInsert.php';

$fname = htmlspecialchars($_POST['fname']);
$lname = htmlspecialchars($_POST['lname']);
$email = htmlspecialchars($_POST['email']);
$username = htmlspecialchars($_POST['username']);
$password = htmlspecialchars($_POST['password']);
$confirmPass = htmlspecialchars($_POST['confirm-pass']);
$gender = $_POST['gender'] ?? '';
$city = $_POST['city'] ?? '';

$isValid = true;
$_SESSION['errors'] = [];
$_SESSION['old'] = $_POST;

if (empty($fname)) {
    $_SESSION['errors']['fname'] = "First name is required";
    $isValid = false;
}
if (empty($lname)) {
    $_SESSION['errors']['lname'] = "Last name is required";
    $isValid = false;
}
if (empty($email)) {
    $_SESSION['errors']['email'] = "Email is required";
    $isValid = false;
}
if (empty($username)) {
    $_SESSION['errors']['username'] = "Username is required";
    $isValid = false;
}
if (empty($password)) {
    $_SESSION['errors']['password'] = "Password is required";
    $isValid = false;
} elseif (strlen($password) < 6) {
    $_SESSION['errors']['password'] = "Password must be at least 6 characters";
    $isValid = false;
}
if ($password !== $confirmPass) {
    $_SESSION['errors']['confirm-pass'] = "Passwords do not match";
    $isValid = false;
}
if (empty($gender)) {
    $_SESSION['errors']['gender'] = "Please select gender";
    $isValid = false;
}
if (empty($city)) {
    $_SESSION['errors']['city'] = "Please select a city";
    $isValid = false;
}

registerUser($fname, $lname, $email, $username, $password, $gender, $city, $usertype);

header("Location: ../View/login.php");
?>