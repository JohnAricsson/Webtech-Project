<?php
session_start();
include '../Controller/background.php';

if ($_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors']);
unset($_SESSION['old']);

$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "webtech";

$conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$cities = [];
$sql = "SELECT DISTINCT StartCity AS city FROM routes
        UNION
        SELECT DISTINCT DestCity AS city FROM routes
        ORDER BY city ASC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cities[] = $row['city'];
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Buses</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/home.css">



</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">
    <header>
        <div class=" container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-bus"></i>
                    <span>City Bus System</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="home.php" class="active">Home</a></li>
                        <li><a href="../View/Profile.php">Profile</a></li>
                        <li><a href="../Controller/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="search-container" style="margin-top: 10rem; margin-bottom: 10rem;">
            <form class="search-form" action="../Controller/homeAction.php" method="POST" novalidate autocomplete="off">
                <div class="form-group">
                    <label for="from-station">From</label>
                    <select id="from-station" name="from">
                        <option value="" disabled selected>Choose a Starting City</option>
                        <?php foreach ($cities as $city): ?>
                            <option value="<?php echo htmlspecialchars($city); ?>" <?php echo ($old['from'] ?? '') === $city ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($city); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span><?php echo $errors['from'] ?? ''; ?></span>
                    <span><?php echo $errors['same_station'] ?? ''; ?></span>
                </div>

                <div class="form-group">
                    <label for="to-station">To</label>
                    <select id="to-station" name="to">
                        <option value="" disabled selected>Choose a Destination City</option>
                        <?php foreach ($cities as $city): ?>
                            <option value="<?php echo htmlspecialchars($city); ?>" <?php echo ($old['to'] ?? '') === $city ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($city); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span><?php echo $errors['to'] ?? ''; ?></span>
                </div>

                <div class="form-group">
                    <label for="date-of-journey">Date of Journey</label>
                    <div class="date-input-container">
                        <input type="text" id="date-of-journey" name="date" placeholder="Pick a date"
                            onfocus="(this.type='date')" onblur="(this.type='text')"
                            value="<?php echo htmlspecialchars($old['date'] ?? ''); ?>">
                        <i class="fas fa-calendar-days"></i>
                    </div>
                    <span><?php echo $errors['date'] ?? ''; ?></span>
                </div>

                <div class="form-group">
                    <label for="class">Choose Class</label>
                    <select id="class" name="class">
                        <option value="" disabled <?php echo empty($old['class']) ? 'selected' : ''; ?>>Choose a Class
                        </option>
                        <option value="economy" <?php echo ($old['class'] ?? '') === 'economy' ? 'selected' : ''; ?>>
                            Economy</option>
                        <option value="business" <?php echo ($old['class'] ?? '') === 'business' ? 'selected' : ''; ?>>
                            Business</option>
                        <option value="first-class" <?php echo ($old['class'] ?? '') === 'first-class' ? 'selected' : ''; ?>>First Class</option>
                    </select>
                    <span><?php echo $errors['class'] ?? ''; ?></span>
                </div>

                <button type="submit" class="search-button">Search Bus</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>About Us</h3>
                    <p>City Bus System has been serving the community for over 20 years with reliable and affordable
                        public transportation.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Routes & Schedules</a></li>
                        <li><a href="#">Fares & Passes</a></li>
                        <li><a href="#">Service Alerts</a></li>
                        <li><a href="#">About Us</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Customer Service</h3>
                    <ul>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Lost & Found</a></li>
                        <li><a href="change-password.html">My Account</a></li>
                        <li><a href="feedback.html">Feedback</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Transit Way, City</li>
                        <li><i class="fas fa-phone"></i> (123) 456-7890</li>
                        <li><i class="fas fa-envelope"></i> info@citybussystem.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Sun: 5:00 AM - 12:00 AM</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 City Bus System. All rights reserved.</p>
            </div>
        </div>
    </footer>


</body>

</html>