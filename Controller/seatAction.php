<?php
session_start();
include '../Model/seatInsert.php'; // fixed path

$_SESSION['errors'] = [];
$_SESSION['old'] = [];
$isValid = true;
$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$bus = htmlspecialchars(trim($_POST['bus'] ?? ''));

$selectedSeats = json_decode($_POST['selectedSeats'] ?? '[]', true);

$_SESSION['old'] = [
    'name' => $name,
    'phone' => $phone,
    'email' => $email,
    'bus' => $bus,
    'selectedSeats' => json_encode($selectedSeats)
];
// Validation
if (empty($name)) {
    $_SESSION['errors']['name'] = "Full name is required";
    $isValid = false;
}

if (empty($phone)) {
    $_SESSION['errors']['phone'] = "Phone number is required";
    $isValid = false;
}

if (empty($email)) {
    $_SESSION['errors']['email'] = "Email is required";
    $isValid = false;
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['errors']['email'] = "Invalid email format";
    $isValid = false;
}

if (empty($bus)) {
    $_SESSION['errors']['bus'] = "Please select a bus";
    $isValid = false;
}

if (empty($selectedSeats) || !is_array($selectedSeats)) {
    $_SESSION['errors']['seats'] = "You must select at least one seat.";
    $isValid = false;
}

if (count($selectedSeats) > 4) {
    $_SESSION['errors']['seats'] = "You cannot select more than 4 seats.";
    $isValid = false;
}

// Calculate price
$seatClass = htmlspecialchars($_SESSION['seatClass'] ?? 'economy');
$seatClassPrice = [
    "economy" => 1200,
    "business" => 1500,
    "first-class" => 2000
];

$pricePerSeat = $seatClassPrice[$seatClass] ?? 1200;
$totalAmount = count($selectedSeats) * $pricePerSeat;
$_SESSION['totalAmount'] = $totalAmount;


if ($isValid) {
    insertBooking($name, $phone, $email, $bus, $seatClass, $selectedSeats, $totalAmount);
    $_SESSION['booking'] = [
        "name" => $name,
        "phone" => $phone,
        "email" => $email,
        "bus" => $bus,
        "seatClass" => $seatClass,
        "seats" => $selectedSeats,
        "pricePerSeat" => $pricePerSeat,
        "totalAmount" => $totalAmount
    ];
    header("Location: ../View/payment.php");
    exit();
} else {
    header("Location: ../View/bus-seats.php");
    exit();
}
