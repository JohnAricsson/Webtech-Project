<?php

session_start();
include '../Controller/background.php';

if ($_SESSION['loggedin'] !== true) {
  header("Location: login.php");
  exit();
}

$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname = "webtech";
$conn = mysqli_connect($servername, $usernameDB, $passwordDB, $dbname);
if (!$conn)
  die("Connection failed: " . mysqli_connect_error());

$operatorList = mysqli_query($conn, "SELECT * FROM operators");

$routeList = mysqli_query($conn, "SELECT * FROM routes");


$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['old']);
unset($_SESSION['errors']);


$sql = "SELECT name, phone, email, bus, seat_class, seats, total_amount 
        FROM bookings";

$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>City Bus System-Admin panel</title>
  <link rel="stylesheet" href="admin.css">
</head>

<body style="background-color: <?php echo $backgroundColor; ?>;">

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="#operators">Bus Operators</a></li>
      <li><a href="#routes">Routes</a></li>
      <li><a href="#bookings">Bookings Report</a></li>
      <li><a href="#notifications">Notifications</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header>
      <h1>Welcome, Admin</h1>
      <div class="profile">
        <a href="profile.php" target="_self">View Profile</a> |
        <a href="../Controller/logout.php" target="_self">Logout</a>
      </div>
    </header>


    <section id="operators" class="section">
      <h2>Manage Bus Operators</h2>
      <div class="subsection">
        <h3>Add New Operator</h3>
        <form class="form" id="operatorForm" method="POST" action="../Controller/adminAction.php" autocomplete="off">
          <input type="hidden" name="form_type" value="operator">
          <input type="text" name="operator_name" placeholder="Operator Name"
            value="<?php echo $old['operator_name'] ?? ''; ?>">
          <span><?php echo $errors['operator_name'] ?? ''; ?></span>
          <input type="text" name="contact_person" placeholder="Contact Person"
            value="<?php echo $old['contact_person'] ?? ''; ?>">
          <span><?php echo $errors['contact_person'] ?? ''; ?></span>
          <input type="email" name="email" placeholder="Email" value="<?php echo $old['email'] ?? ''; ?>">
          <span><?php echo $errors['email'] ?? ''; ?></span>
          <input type="text" name="phone" placeholder="Phone Number" value="<?php echo $old['phone'] ?? ''; ?>">
          <span><?php echo $errors['phone'] ?? ''; ?></span>
          <button>Add Operator</button>
        </form>
      </div>

      <div class="subsection">
        <h3>Operators</h3>
        <table id="operatorTable">
          <thead>
            <tr>
              <th>Name</th>
              <th>Contact Person</th>
              <th>Email</th>
              <th>Phone</th>
            </tr>
          </thead>
          <tbody>
            <!--Data load -->
          </tbody>
        </table>
      </div>
    </section>



    <section id="routes" class="section">
      <h2>Manage Routes</h2>
      <div class="subsection">
        <h3>Add New Route</h3>
        <form class="form" id="routeForm" method="POST" action="../Controller/adminAction.php" autocomplete="off">
          <input type="hidden" name="form_type" value="route">
          <input type="text" name="start_city" placeholder="Start City" value="<?php echo $old['start_city'] ?? ''; ?>">
          <span><?php echo $errors['start_city'] ?? ''; ?></span>
          <input type="text" name="dest_city" placeholder="Destination City"
            value="<?php echo $old['dest_city'] ?? ''; ?>">
          <span><?php echo $errors['dest_city'] ?? ''; ?></span>
          <input type="number" name="distance" placeholder="Distance (km)"
            value="<?php echo $old['distance'] ?? ''; ?>">
          <span><?php echo $errors['distance'] ?? ''; ?></span>
          <button>Add Route</button>
        </form>
      </div>

      <div class="subsection">
        <h3>Routes</h3>
        <table>
          <tr>
            <th>From</th>
            <th>To</th>
            <th>Distance</th>
          </tr>
          <?php while ($row = mysqli_fetch_assoc($routeList)): ?>
            <tr>
              <td><?php echo $row['StartCity']; ?></td>
              <td><?php echo $row['DestCity']; ?></td>
              <td><?php echo $row['Distance']; ?> km</td>

            </tr>
          <?php endwhile; ?>
        </table>
      </div>
    </section>

    <section id="bookings" class="section">
      <h2>View Bookings Report</h2>
      <table>
        <tr>
          <th>Passenger</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Bus</th>
          <th>Seat Class</th>
          <th>Seats</th>
          <th>Total Amount</th>
        </tr>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['phone']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['bus']); ?></td>
              <td><?php echo htmlspecialchars($row['seat_class']); ?></td>
              <td><?php echo htmlspecialchars($row['seats']); ?></td>
              <td>৳ <?php echo number_format($row['total_amount']); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="10" style="text-align:center;">No bookings found</td>
          </tr>
        <?php endif; ?>
      </table>
    </section>

    <section id="notifications" class="section">
      <h2>Send Notifications</h2>
      <form class="form" id="notificationForm" method="POST" action="../Controller/adminAction.php" novalidate
        autocomplete="off">
        <input type="hidden" name="form_type" value="notification">
        <textarea name="message" placeholder="Write notification message..."
          rows="10"><?php echo $old['message'] ?? ''; ?></textarea>
        <span><?php echo $errors['message'] ?? ''; ?></span>
        <button>Send</button>
      </form>
    </section>

  </div>

  <script src="script.js"></script>

</body>

</html>