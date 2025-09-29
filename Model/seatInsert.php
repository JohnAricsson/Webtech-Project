<?php


$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "webtech";

$conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

function insertBooking($name, $phone, $email, $bus, $seatClass, $seats, $totalAmount)
{
    global $conn;
    $seatList = implode(",", $seats);

    $sql = "INSERT INTO bookings (name, phone, email, bus, seat_class, seats, total_amount) 
            VALUES ('$name', '$phone', '$email', '$bus', '$seatClass', '$seatList', $totalAmount)";

    return mysqli_query($conn, $sql);
}


?>