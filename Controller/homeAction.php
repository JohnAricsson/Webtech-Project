<?php
session_start();

$_SESSION['errors'] = [];
$_SESSION['old'] = [];

$from = htmlspecialchars($_POST['from'] ?? '');
$to = htmlspecialchars($_POST['to'] ?? '');
$date = htmlspecialchars($_POST['date'] ?? '');
$class = htmlspecialchars($_POST['class'] ?? '');

$isValid = true;

$_SESSION['old'] = [
    'from' => $from,
    'to' => $to,
    'date' => $date,
    'class' => $class
];

if (empty($from)) {
    $_SESSION['errors']['from'] = "Please enter your starting station.";
    $isValid = false;
}

if (empty($to)) {
    $_SESSION['errors']['to'] = "Please enter your destination station.";
    $isValid = false;
}

if (!empty($from) && !empty($to) && strtolower($from) === strtolower($to)) {
    $_SESSION['errors']['same_station'] = "Starting and destination stations cannot be the same.";
    $isValid = false;
}

if (empty($date)) {
    $_SESSION['errors']['date'] = "Please select a date of journey.";
    $isValid = false;
} else {
    $today = date("Y-m-d");
    if ($date < $today) {
        $_SESSION['errors']['date'] = "Date of journey cannot be in the past.";
        $isValid = false;
    }
}

if (empty($class)) {
    $_SESSION['errors']['class'] = "Please select a class.";
    $isValid = false;
}

if ($isValid) {
    $_SESSION['from'] = $from;
    $_SESSION['to'] = $to;
    $_SESSION['date'] = $date;
    $_SESSION['seatClass'] = $class;
    header("Location: ../View/bus-seats.php");
    exit();
} else {
    header("Location: ../View/home.php");
    exit();
}
