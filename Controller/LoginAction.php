<?php
session_start();
$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "webtech";

$conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);

if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}

$username = htmlspecialchars($_POST['username']);
$password = htmlspecialchars($_POST['password']);

$isValid = true;

$_SESSION['errors'] = [];
$_SESSION['old'] = [
	'username' => $username
];

if (empty($username)) {
	$_SESSION['errors']['username'] = "Please fill up the username properly";
	$isValid = false;
}

if (empty($password)) {
	$_SESSION['errors']['password'] = "Please fill up the password properly";
	$isValid = false;
}

if ($isValid) {
	$sql = "SELECT * FROM users WHERE Username = '$username'";
	$result = mysqli_query($conn, $sql);


	$row = mysqli_fetch_assoc($result);

	if (
		$row['Password'] === $password &&
		$row['Usertype'] === "admin"
	) {
		$_SESSION['loggedin'] = true;
		$_SESSION['username'] = $username;

		mysqli_close($conn);
		header("Location: ../View/admin.php");
		exit();
	} else if (
		$row['Password'] === $password &&
		$row['Usertype'] === "user"
	) {
		$_SESSION['loggedin'] = true;
		$_SESSION['username'] = $username;
		mysqli_close($conn);
		header("Location: ../View/home.php");
		exit();
	} else {
		$_SESSION['errors']['login'] = "Username or password does not match";
	}
}

header("Location: ../View/login.php");
exit();
?>