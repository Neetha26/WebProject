<?php
require('db_config.php');
session_start();

// User must be logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$logged_in_email = $_SESSION["user_email"];
$booking_success = false;
$email_mismatch = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_id = $_POST['room_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $amount = $_POST['amount'];

    // Email mismatch check
    if ($email !== $logged_in_email) {
        $email_mismatch = true;
    } else {
        // Upload identity card
        $target_dir = "uploads/";
        $extension = pathinfo($_FILES['identity_card']['name'], PATHINFO_EXTENSION);
        $identity_card_name = uniqid() . '.' . $extension;
        $target_file = $target_dir . $identity_card_name;

        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($_FILES['identity_card']['type'], $allowed_types)) {
            echo "<script>alert('Invalid file type. Please upload JPG or PNG.'); window.history.back();</script>";
            exit();
        }

        move_uploaded_file($_FILES["identity_card"]["tmp_name"], $target_file);

        // Insert payment
        $query = "INSERT INTO payments (room_id, name, email, phone, checkin_date, checkout_date, adults, children, identity_card, amount) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$room_id, $name, $email, $phone, $checkin_date, $checkout_date, $adults, $children, $identity_card_name, $amount]);

        $booking_success = true;
    }
}

// Fetch room info
$room_id = $_GET['id'] ?? 0;
$query = "SELECT * FROM available WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);
$tax = 0.18 * $room['price'];
$total_amount = $room['price'] + $tax;
$today = date("Y-m-d");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
        }
        .payment-container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-success {
            width: 100%;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="#">SHINE</a>
        <a href="room_details.php?id=<?php echo $room_id; ?>" class="btn btn-outline-secondary">← Back</a>
    </div>
</nav>

<!-- Payment Form -->
<div class="container">
    <div class="payment-container">
        <h2 class="text-center">Payment for <?php echo htmlspecialchars($room['room_name']); ?></h2>

        <div class="card p-3">
            <p>Room Price: ₹<?php echo number_format($room['price'], 2); ?></p>
            <p>Tax (18%): ₹<?php echo number_format($tax, 2); ?></p>
            <h4>Total Amount: ₹<?php echo number_format($total_amount, 2); ?></h4>

            <form method="POST" enctype="multipart/form-data" id="paymentForm">
                <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                <input type="hidden" name="amount" value="<?php echo $total_amount; ?>">

                <label>Name:</label>
                <input type="text" class="form-control" name="name" required>

                <label>Email:</label>
                <input type="email" class="form-control" name="email" id="emailInput" required>

                <label>Phone:</label>
                <input type="text" class="form-control" name="phone" required>

                <label>Check-in Date:</label>
                <input type="date" class="form-control" id="checkin_date" name="checkin_date" min="<?php echo $today; ?>" required>

                <label>Check-out Date:</label>
                <input type="date" class="form-control" id="checkout_date" name="checkout_date" min="<?php echo $today; ?>" required>

                <label>Adults:</label>
                <input type="number" class="form-control" name="adults" min="1" required>

                <label>Children:</label>
                <input type="number" class="form-control" name="children" min="0" required>

                <label>Upload Identity Proof:</label>
                <input type="file" class="form-control" name="identity_card" required>

                <button type="submit" class="btn btn-success mt-3">Book Now</button>
            </form>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title w-100" id="successModalLabel">Booking Confirmed</h5>
      </div>
      <div class="modal-body">
        🎉 Your booking was successful!<br>
        You will be redirected shortly.
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Prevent selecting past dates
    document.getElementById('checkin_date').addEventListener('change', function () {
        var checkin = this.value;
        document.getElementById('checkout_date').min = checkin;
    });

    // Show modal if booking was successful
    <?php if ($booking_success): ?>
        const modal = new bootstrap.Modal(document.getElementById('successModal'));
        modal.show();
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 3000);
    <?php endif; ?>

    // Show alert if email mismatch
    <?php if ($email_mismatch): ?>
        alert("Please enter the correct email associated with your login.");
    <?php endif; ?>
</script>
</body>
</html>
