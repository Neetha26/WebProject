<?php
require('db_check.php'); // Database connection
session_start();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $bookingId = $_POST['booking_id'];
    $action = $_POST['action'] === 'approve' ? 'approved' : 'cancelled';

    $updateQuery = "UPDATE payments SET status = :status WHERE id = :id";
    $updateStmt = $pdo->prepare($updateQuery);
    $updateStmt->execute(['status' => $action, 'id' => $bookingId]);
}

// Fetch all bookings
$query = "SELECT * FROM payments ORDER BY checkin_date ASC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Check Bookings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background-color: #f4f4f4;
    }
    .container {
        margin-top: 30px;
    }
    .table-container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f1f3f6;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background-color: #1f2937;
            color: #fff;
            height: 100vh;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }

        .sidebar .admin-info {
            text-align: center;
            padding: 20px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .admin-info img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .sidebar .admin-info h3 {
            font-size: 18px;
            margin: 0;
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s ease;
            font-size: 15px;
        }

        .nav-link:hover {
            background-color: #374151;
            color: #fff;
        }

        .nav-link.logout {
            margin-top: auto;
            background-color: #dc3545;
            color: white;
        }

        .nav-link.logout:hover {
            background-color: #b02a37;
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 18px;
        }

        .main-content {
            flex-grow: 1;
            padding: 40px;
        }

        .main-content h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #1f2937;
        }

        .main-content p {
            font-size: 16px;
            color: #6b7280;
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-link {
                width: 100%;
                text-align: center;
                justify-content: center;
                padding: 12px 10px;
            }

            .main-content {
                padding: 20px;
            }

            .sidebar .admin-info {
                display: none;
            }
        }
  </style>
</head>
<body>

<div class="sidebar">
    <div class="admin-info">
        <img src="https://i.ibb.co/LdWkF7q/admin-avatar.png" alt="Admin Avatar">
        <h3>Admin Panel</h3>
    </div>
    <a class="nav-link" href="add_room.php"><i class="fas fa-bed"></i> Add Rooms</a>
    <a class="nav-link" href="check_bookings.php"><i class="fas fa-calendar-check"></i> Check Bookings</a>
    <a class="nav-link" href="check_messages.php"><i class="fas fa-envelope"></i> Check Messages</a>
    <a class="nav-link" href="admin_testimonicals.php"><i class="fas fa-comment-dots"></i> Testimonials</a>
    <a class="nav-link" href="admin_facilities.php"><i class="fas fa-cogs"></i> Facilities</a>
    <a class="nav-link" href="manage_users.php"><i class="fas fa-users-cog"></i> Manage Users</a>
    <a class="nav-link logout" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>


<div class="container">
    <h2 class="text-center">Room Bookings</h2>
    <div class="table-container">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Guests</th>
                    <th>Amount</th>
                    <th>ID Proof</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $index => $booking): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($booking['name']) ?></td>
                        <td><?= htmlspecialchars($booking['email']) ?></td>
                        <td><?= htmlspecialchars($booking['phone']) ?></td>
                        <td><?= htmlspecialchars($booking['checkin_date']) ?></td>
                        <td><?= htmlspecialchars($booking['checkout_date']) ?></td>
                        <td><?= "Adults: {$booking['adults']} | Children: {$booking['children']}" ?></td>
                        <td>₹<?= number_format($booking['amount'], 2) ?></td>
                        <td><a href="uploads/<?= htmlspecialchars($booking['identity_card']) ?>" target="_blank">View</a></td>
                        <td>
                            <?php
                                $status = $booking['status'] ?? 'pending';
                                $badgeClass = match ($status) {
                                    'approved' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-warning text-dark'
                                };
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                        </td>
                        <td>
                            <?php if ($booking['status'] !== 'approved'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($booking['status'] !== 'cancelled'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                    <input type="hidden" name="action" value="cancel">
                                    <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
