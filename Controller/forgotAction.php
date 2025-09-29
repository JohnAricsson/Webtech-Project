<?php
session_start();
include '../Model/forgotUpdate.php';
$email = $_POST['email'] ?? '';
$newPassword = $_POST['new-password'] ?? '';
$confirmPass = $_POST['confirm-pass'] ?? '';

$isValid = true;
$_SESSION['errors'] = [];
$_SESSION['old'] = $_POST;

if (empty($email)) {
    $_SESSION['errors']['email'] = "Email is required";
    $isValid = false;
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['errors']['email'] = "Invalid email format";
    $isValid = false;
}

if (empty($newPassword)) {
    $_SESSION['errors']['new-password'] = "New password is required";
    $isValid = false;
} elseif (strlen($newPassword) < 6) {
    $_SESSION['errors']['new-password'] = "Password must be at least 6 characters long";
    $isValid = false;
}

if ($newPassword !== $confirmPass) {
    $_SESSION['errors']['confirm-pass'] = "Passwords do not match";
    $isValid = false;
}

if (!$isValid) {
    header("Location: ../View/forgot_pass.php");
    exit();
}

updatePassword($email, $newPassword);
header("Location: ../View/login.php");

exit();
