<?php
session_start();
include '../Controller/background.php';

if (!isset($_SESSION['booking']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../View/login.php");
    exit();
}

$booking = $_SESSION['booking'];
$seats = $booking['seats'] ?? [];
$seatClass = $booking['seatClass'] ?? 'economy';
$totalAmount = $booking['totalAmount'] ?? 0;
$bus = $booking['bus'] ?? 'N/A';
$from = $_SESSION['from'] ?? 'N/A';
$to = $_SESSION['to'] ?? 'N/A';
$date = $_SESSION['date'] ?? 'N/A';
$time = $_SESSION['time'] ?? '08:00 AM';
$serviceCharge = 50;
$grandTotal = $totalAmount + $serviceCharge;

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Bd Bus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../styles/payment.css">
</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">

    <div class="payment-card">
        <div class="payment-header">
            <h1>Complete Your Payment</h1>
        </div>

        <div class="payment-body">
            <div class="trip-info">
                <div class="location">
                    <h3><?php echo htmlspecialchars($from); ?></h3>
                    <p><?php echo htmlspecialchars($time); ?></p>
                    <p><?php echo htmlspecialchars($date); ?></p>
                </div>
                <div class="divider">
                    <div class="divider-line"></div>
                    <i class="fas fa-bus"></i>
                    <div class="divider-line"></div>
                </div>
                <div class="location">
                    <h3><?php echo htmlspecialchars($to); ?></h3>
                    <p><?php echo htmlspecialchars($time); ?></p>
                    <p><?php echo htmlspecialchars($date); ?></p>
                </div>
            </div>

            <div class="payment-form">
                <h3>Payment Information</h3>
                <form id="payment-form" action="../Controller/paymentAction.php" method="POST" novalidate
                    autocomplete="off">
                    <div class="form-group">
                        <label for="card-number">Card Number</label>
                        <input type="text" id="card-number" name="card_number" class="form-control"
                            placeholder="1234 5678 9012 3456" required>
                        <span class="error"><?php echo $errors['card_number'] ?? ''; ?></span>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label for="expiry">Expiry Date</label>
                                <input type="text" id="expiry" name="expiry" class="form-control" placeholder="MM/YY"
                                    required>
                                <span class="error"><?php echo $errors['expiry'] ?? ''; ?></span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" name="cvv" class="form-control" placeholder="123" required>
                                <span class="error"><?php echo $errors['cvv'] ?? ''; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="card-name">Name on Card</label>
                        <input type="text" id="card-name" name="card_name" class="form-control" placeholder="John Doe"
                            required>
                        <span class="error"><?php echo $errors['card_name'] ?? ''; ?></span>
                    </div>

                    <div class="summary">
                        <h3>Order Summary</h3>
                        <div class="summary-item">
                            <span>Seats:</span>
                            <span><?php echo htmlspecialchars(implode(', ', $seats)); ?></span>
                        </div>
                        <div class="summary-item">
                            <span>Bus Fare (<?php echo count($seats); ?> seats ×
                                ৳<?php echo number_format($booking['pricePerSeat']); ?>):</span>
                            <span>৳<?php echo number_format($totalAmount); ?></span>
                        </div>
                        <div class="summary-item">
                            <span>Service Charge:</span>
                            <span>৳<?php echo number_format($serviceCharge); ?></span>
                        </div>
                        <div class="summary-item total">
                            <span>Total Amount:</span>
                            <span>৳<?php echo number_format($grandTotal); ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-pay">
                        <i class="fas fa-lock"></i> Pay Now
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.getElementById("payment-form").addEventListener("submit", function (e) {

            const cardNumber = document.getElementById("card-number").value.trim();
            const expiry = document.getElementById("expiry").value.trim();
            const cvv = document.getElementById("cvv").value.trim();
            const cardName = document.getElementById("card-name").value.trim();

            const cardRegex = /^\d{16}$/;
            const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/;
            const cvvRegex = /^\d{3}$/;

            if (!cardRegex.test(cardNumber.replace(/\s+/g, ''))) {
                alert("Enter a valid 16-digit card number.");

                return;
            }
            if (!expiryRegex.test(expiry)) {
                alert("Enter a valid expiry date (MM/YY).");

                return;
            }
            if (!cvvRegex.test(cvv)) {
                alert("Enter a valid 3-digit CVV.");
                return;
            }
            if (cardName === "") {
                alert("Cardholder name is required.");
                return;
            }
        });
    </script>
</body>

</html>