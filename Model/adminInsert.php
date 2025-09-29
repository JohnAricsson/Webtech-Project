<?php

$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "webtech";

$conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

function insertOperator($name, $contact, $email, $phone)
{
    global $conn;
    $sql = "INSERT INTO operators (Name, ContactPerson, Email, Phone) VALUES ('$name', '$contact', '$email', '$phone')";
    return mysqli_query($conn, $sql);
}

function insertRoute($start, $dest, $distance)
{
    global $conn;
    $sql = "INSERT INTO routes (StartCity, DestCity, Distance) VALUES ('$start', '$dest', '$distance')";
    return mysqli_query($conn, $sql);
}

function insertNotification($message)
{
    global $conn;
    $sql = "INSERT INTO notifications (Message) VALUES ('$message')";
    return mysqli_query($conn, $sql);
}



?>