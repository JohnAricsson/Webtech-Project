<?php
$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "webtech";

$conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);
if (!$conn)
  die("Connection failed: " . mysqli_connect_error());

$result = mysqli_query($conn, "SELECT * FROM operators");

while ($row = mysqli_fetch_assoc($result)) {
  echo "<tr>";
  echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
  echo "<td>" . htmlspecialchars($row['ContactPerson']) . "</td>";
  echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
  echo "<td>" . htmlspecialchars($row['Phone']) . "</td>";
  echo "</tr>";
}

mysqli_close($conn);
?>