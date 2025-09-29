<?php
session_start();
include '../Model/profileUpdate.php';


$username = $_SESSION['username'] ?? '';
$password = $_POST['password'] ?? '';
$email = $_POST['email'] ?? '';

$errors = [];
$isValid = true;

if (empty($password)) {
    $errors['password'] = "Password is required";
    $isValid = false;
}

if (empty($email)) {
    $errors['email'] = "Email is required";
    $isValid = false;
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Invalid email format";
    $isValid = false;
}

if (!$isValid) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header("Location: ../View/profile.php");
    exit();
}

updateUserProfile($username, $email, $password);

header("Location: ../View/admin.php");
exit();
