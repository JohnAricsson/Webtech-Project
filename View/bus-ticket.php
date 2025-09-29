<?php
session_start();

if ($_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$booking = $_SESSION['booking'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Ticket - Bd Bus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/bus-seats.css">
</head>

<body style="background-color: #f5f5f5;">

    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-bus"></i>
                    <span>Bd Bus</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="home.php" class="active">Home</a></li>
                        <li><a href="../View/profile.php">Profile</a></li>
                        <li><a href="../Controller/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="seats-section">
        <div class="container">
            <h1>My Ticket</h1>

            <?php if ($booking): ?>
                <div class="bus-layout">
                    <div class="ticket-summary">
                        <div class="summary-details">
                            <div class="summary-item">
                                <span>Name</span>
                                <strong><?php echo htmlspecialchars($booking['name']); ?></strong>
                            </div>
                            <div class="summary-item">
                                <span>Phone</span>
                                <strong><?php echo htmlspecialchars($booking['phone']); ?></strong>
                            </div>
                            <div class="summary-item">
                                <span>Email</span>
                                <strong><?php echo htmlspecialchars($booking['email']); ?></strong>
                            </div>
                            <div class="summary-item">
                                <span>Bus</span>
                                <strong><?php echo htmlspecialchars($booking['bus']); ?>
                                    (<?php echo htmlspecialchars($booking['seatClass']); ?>)</strong>
                            </div>
                            <div class="summary-item">
                                <span>Seats</span>
                                <strong><?php echo implode(', ', $booking['seats']); ?></strong>
                            </div>
                            <div class="summary-item">
                                <span>Price per Seat</span>
                                <strong>৳ <?php echo number_format($booking['pricePerSeat']); ?></strong>
                            </div>
                            <div class="summary-item total">
                                <span>Total Amount</span>
                                <strong>৳ <?php echo number_format($booking['totalAmount']); ?></strong>
                            </div>

                        </div>
                    </div>
                </div>
            <?php else: ?>
                <p style="text-align:center; font-size:1.2rem;">You have no bookings yet.</p>
            <?php endif; ?>

        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <p>&copy; 2025 Bd Bus. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>