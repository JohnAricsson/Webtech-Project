<?php
session_start();
include '../Model/confirmBooking.php';



$errors = [];
$bookingId = $_SESSION['booking']['id'] ?? null;

$card_number = trim($_POST['card_number'] ?? '');
$expiry = trim($_POST['expiry'] ?? '');
$cvv = trim($_POST['cvv'] ?? '');
$card_name = trim($_POST['card_name'] ?? '');

if (empty($card_number))
    $errors['card_number'] = "Card number is required";
if (empty($expiry))
    $errors['expiry'] = "Expiry date is required";
if (empty($cvv))
    $errors['cvv'] = "CVV is required";
if (empty($card_name))
    $errors['card_name'] = "Name on card is required";

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: ../View/payment.php");
    exit();
}

header("Location: ../View/bus-ticket.php");
exit();
