<?php
session_start();
require('db_config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Cancel Booking
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $update = $pdo->prepare("UPDATE payments SET status = 'Cancelled' WHERE id = ? AND email = ?");
    $update->execute([$cancel_id, $_SESSION['user_email']]);
    echo "<script>alert('Booking Cancelled Successfully'); window.location.href='profile.php';</script>";
    exit;
}

// Get user info
$user_id = $_SESSION['user_id'];
$query = "SELECT name, email FROM users WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$_SESSION['user_email'] = $user['email']; // Store email in session for cancellation logic

// Get bookings
$booking_query = "SELECT p.*, a.room_name 
                  FROM payments p 
                  JOIN available a ON p.room_id = a.id 
                  WHERE p.email = ? 
                  ORDER BY p.checkin_date DESC";
$booking_stmt = $pdo->prepare($booking_query);
$booking_stmt->execute([$user['email']]);
$bookings = $booking_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
        }
        .profile-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
        }
        .section-title {
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="index.php"><b>SHINE</b></a>
    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav" me-auto mb-2 mb-lg-0>
        <li class="nav-item">
          <a class="nav-link active me-2" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="rooms_availabilty.php">Rooms</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="facilities.php">Facilities</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="contact.php">Contact Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="about.php">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="testimonicals .php">Testimonials</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="profile.php">Profile</a>
      </li>
      <li class="nav-item">
          <a class="nav-link me-2" href="login.php">Login</a>
      </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
    <div class="profile-container">
        <h2 class="mb-4 text-center">Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h2>

        <!-- User Info -->
        <div class="mb-4">
            <div class="section-title">Your Information</div>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <!-- Booking History -->
        <div class="section-title">Booking History</div>
        <?php if (count($bookings) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Room</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1;
                        $today = date("Y-m-d");
                        foreach ($bookings as $booking): 
                            $status = strtolower($booking['status']);
                            $is_past = ($booking['checkout_date'] < $today);

                            // Badge logic
                            switch ($status) {
                                case 'approved':
                                    $status_badge = $is_past ? 'Completed' : 'Approved';
                                    $badge_class = 'bg-success';
                                    break;
                                case 'cancelled':
                                    $status_badge = 'Cancelled';
                                    $badge_class = 'bg-danger';
                                    break;
                                default:
                                    $status_badge = 'Pending';
                                    $badge_class = 'bg-warning text-dark';
                                    break;
                            }
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($booking['room_name']); ?></td>
                            <td><?php echo $booking['checkin_date']; ?></td>
                            <td><?php echo $booking['checkout_date']; ?></td>
                            <td>₹<?php echo number_format($booking['amount'], 2); ?></td>
                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo $status_badge; ?></span></td>
                            <td>
                                <?php if ($status !== 'cancelled' && !$is_past): ?>
                                    <a href="profile.php?cancel_id=<?php echo $booking['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</a>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">You have no bookings yet.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
