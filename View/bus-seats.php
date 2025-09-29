<?php
session_start();
include '../Controller/background.php';

if ($_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];


$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "webtech";
$conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);
if (!$conn)
    die("Connection failed: " . mysqli_connect_error());

$from = $_SESSION['from'] ?? "N/A";
$to = $_SESSION['to'] ?? "N/A";
$date = $_SESSION['date'] ?? "N/A";

$times = ["06:00 AM", "08:00 AM", "10:00 AM", "12:00 PM", "02:00 PM", "04:00 PM", "06:00 PM", "08:00 PM"];
$randomTime = $times[array_rand($times)];

$operators = [];
$sql = "SELECT Name FROM operators";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $operators[] = $row['Name'];
    }
}

$selectedSeats = $_SESSION['old']['selectedSeats'] ?? [];
if (is_string($selectedSeats)) {
    $selectedSeats = json_decode($selectedSeats, true);
}

$today = date('Y-m-d');
$sql = "DELETE FROM bookings WHERE date < '$today'";
mysqli_query($conn, $sql);

// Seat price for JS
$seatClass = $_SESSION['seatClass'] ?? 'economy';
$seatClassPrice = [
    "economy" => 1200,
    "business" => 1500,
    "first-class" => 2000
];
$pricePerSeat = $seatClassPrice[$seatClass] ?? 1200;

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Seats - Bus Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/bus-seats.css">
</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">

    <header>
        <div class=" container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-bus"></i>
                    <span>Bd Bus</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="home.php" class="active">Home</a></li>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="../Controller/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>


    <main class="seats-section">
        <div class="container">
            <h1>Select Your Seats</h1>


            <div class="bus-layout">
                <div class="steering">
                    <i class="fas fa-bus"></i>
                    <p>Front of Bus</p>
                </div>

                <div class="seats-grid">
                    <?php
                    $seatRows = ['A', 'B', 'C', 'D'];
                    $seatNumbers = range(1, 5);

                    foreach ($seatRows as $row) {
                        foreach ($seatNumbers as $num) {
                            $seatId = $row . $num;
                            $selectedClass = in_array($seatId, $selectedSeats) ? 'selected' : '';
                            echo "<div class='seat $selectedClass' data-seat='$seatId'>$seatId</div><br>";
                        }
                    }
                    ?>
                </div>


                <div class="summary-details">
                    <div class="summary-item"><span>From</span><strong><?php echo htmlspecialchars($from); ?></strong>
                    </div>
                    <div class="summary-item"><span>To</span><strong><?php echo htmlspecialchars($to); ?></strong></div>
                    <div class="summary-item"><span>Date</span><strong><?php echo htmlspecialchars($date); ?></strong>
                    </div>
                    <div class="summary-item"><span>Time</span><strong><?php echo $randomTime; ?></strong></div>
                </div>

                <div class="selected-seats">
                    <h4>Selected Seats</h4>
                    <div id="selected-seats">
                        <p>No seats selected yet</p>
                    </div>
                    <span class="error"><?php echo $errors['seats'] ?? ''; ?></span>

                </div>

                <form id="passenger-form" action="../Controller/seatAction.php" method="POST" autocomplete="off"
                    novalidate>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name"
                            value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>">
                        <span><?php echo $errors['name'] ?? ''; ?></span>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                            value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>">
                        <span><?php echo $errors['phone'] ?? ''; ?></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email"
                            value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
                        <span><?php echo $errors['email'] ?? ''; ?></span>
                    </div>

                    <div class="form-group">
                        <label for="bus">Bus</label>
                        <select name="bus" id="bus">
                            <option value="" disabled <?php echo empty($old['bus']) ? 'selected' : ''; ?>>Select a Bus
                            </option>
                            <?php foreach ($operators as $op): ?>
                                <option value="<?php echo htmlspecialchars($op); ?>" <?php echo ($old['bus'] ?? '') === $op ? 'selected' : ''; ?>><?php echo htmlspecialchars($op); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span><?php echo $errors['bus'] ?? ''; ?></span>
                    </div>

                    <button type="submit" class="btn" id="proceed-btn" disabled>Proceed to Payment</button>
                </form>

            </div>
        </div>
    </main>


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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const seats = document.querySelectorAll('.seat');
            const selectedSeatsContainer = document.getElementById('selected-seats');
            const proceedBtn = document.getElementById('proceed-btn');

            const pricePerSeat = <?php echo $pricePerSeat; ?>;

            let selectedSeats = <?php echo json_encode($selectedSeats); ?>;

            seats.forEach(seat => {
                const seatNumber = seat.getAttribute('data-seat');
                if (selectedSeats.includes(seatNumber)) {
                    seat.classList.add('selected');
                }
            });

            function updateSelectedSeats() {
                if (selectedSeats.length === 0) {
                    selectedSeatsContainer.innerHTML = '<p>No seats selected yet</p>';
                    proceedBtn.disabled = true;
                } else {
                    const totalPrice = selectedSeats.length * pricePerSeat;
                    selectedSeatsContainer.innerHTML =
                        `<p><strong>Seats:</strong> ${selectedSeats.join(', ')}</p>
                         <p><strong>Total Seats:</strong> ${selectedSeats.length}</p>
                         <p><strong>Total Price:</strong> ৳ ${totalPrice.toLocaleString()}</p>`;
                    proceedBtn.disabled = false;
                }
            }

            updateSelectedSeats();

            seats.forEach(seat => {
                seat.addEventListener('click', function () {
                    const seatNumber = this.getAttribute('data-seat');

                    if (this.classList.contains('selected')) {
                        this.classList.remove('selected');
                        selectedSeats = selectedSeats.filter(s => s !== seatNumber);
                    } else if (!this.classList.contains('booked')) {
                        if (selectedSeats.length >= 4) {
                            alert('You can select a maximum of 4 seats');
                            return;
                        }
                        this.classList.add('selected');
                        selectedSeats.push(seatNumber);
                    }

                    updateSelectedSeats();
                });
            });

            document.getElementById('passenger-form').addEventListener('submit', function (e) {
                if (selectedSeats.length === 0) {
                    alert('Please select at least one seat');
                    e.preventDefault();
                    return;
                }

                const existing = this.querySelector('input[name="selectedSeats"]');
                if (existing) existing.remove();

                let hiddenSeats = document.createElement('input');
                hiddenSeats.type = 'hidden';
                hiddenSeats.name = 'selectedSeats';
                hiddenSeats.value = JSON.stringify(selectedSeats);
                this.appendChild(hiddenSeats);
            });

        });
    </script>


</body>

</html>